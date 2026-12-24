#!/usr/bin/env bash
# Test, then deploy origin/main to the live cPanel server over SSH, from this computer.
#
#   bash scripts/deploy.sh            test and deploy
#   bash scripts/deploy.sh --check    everything except the deploy itself (no change to the live site)
#
# Only commits already on origin/main go live: the work happens in a clean copy (git worktree), so
# unfinished edits in your folder are never deployed. Nothing is uploaded unless all three test suites pass.
#
# Settings are read from .env.deploy in the main project folder (never committed):
#   DEPLOY_HOST, DEPLOY_PORT, DEPLOY_USER, DEPLOY_KEY (path of the private SSH key)
#   DEPLOY_PHP_DIR   optional: folder of the PHP to test with; must be the server's version
#   DEPLOY_WORKTREE  optional: where the clean copy lives
#   CF_API_TOKEN, CF_ZONE_ID   optional: empty Cloudflare's cache after the deploy
set -euo pipefail

# Wrapped in braces so bash reads the whole script first: step 1 may replace this very file.
{

CHECK_ONLY=no
case "${1:-}" in
    '') ;;
    --check) CHECK_ONLY=yes ;;
    *) echo "Usage: bash scripts/deploy.sh [--check]" >&2; exit 2 ;;
esac

# The main project folder, also when this is run from another worktree.
ROOT="$(cd "$(dirname "$0")" && cd "$(git rev-parse --path-format=absolute --git-common-dir)/.." && pwd)"
CONFIG="$ROOT/.env.deploy"
[ -f "$CONFIG" ] || { echo "ERROR: $CONFIG is missing. See the top of scripts/deploy.sh." >&2; exit 2; }
setting() { sed -n "s/^$1=//p" "$CONFIG" | tail -n 1 | tr -d '\r' | sed -e 's/^"//' -e 's/"$//'; }

HOST="$(setting DEPLOY_HOST)"; PORT="$(setting DEPLOY_PORT)"; USER_NAME="$(setting DEPLOY_USER)"
KEY="$(setting DEPLOY_KEY)"; PHP_DIR="$(setting DEPLOY_PHP_DIR)"; WORK="$(setting DEPLOY_WORKTREE)"
PORT="${PORT:-22}"; WORK="${WORK:-$ROOT-deploy}"
for v in HOST USER_NAME KEY; do [ -n "${!v}" ] || { echo "ERROR: $v is not set in $CONFIG" >&2; exit 2; }; done
[ -f "$KEY" ] || { echo "ERROR: SSH key not found: $KEY" >&2; exit 2; }
[ -z "$PHP_DIR" ] || export PATH="$PHP_DIR:$PATH"

SSH_OPTS=(-i "$KEY" -o IdentitiesOnly=yes -o BatchMode=yes -o PasswordAuthentication=no -o StrictHostKeyChecking=yes -o ConnectTimeout=30)
remote() { ssh "${SSH_OPTS[@]}" -p "$PORT" "$USER_NAME@$HOST" "$@"; }

# One deploy at a time.
LOCK="$ROOT/.git/deploy.lock"
mkdir "$LOCK" 2>/dev/null || { echo "ERROR: another deploy is running (if not, delete the folder $LOCK)." >&2; exit 1; }
TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"; rmdir "$LOCK" 2>/dev/null || true' EXIT

echo "== 1. Clean copy of origin/main"
git -C "$ROOT" fetch origin main
COMMIT="$(git -C "$ROOT" rev-parse origin/main)"
if [ -e "$WORK/.git" ]; then
    [ -z "$(git -C "$WORK" status --porcelain)" ] || { echo "ERROR: $WORK has changes that are not committed." >&2; exit 1; }
    git -C "$WORK" checkout --quiet --detach "$COMMIT"
else
    git -C "$ROOT" worktree add --detach "$WORK" "$COMMIT"
fi
cd "$WORK"
git log -1 --format='%h %s'

echo "== 2. PHP version (must match the server's)"
php_version() { tail -n 1 | tr -d '\r'; }
LOCAL_PHP="$(php -r 'echo PHP_MAJOR_VERSION, ".", PHP_MINOR_VERSION, "\n";' | php_version)"
SERVER_PHP="$(remote "php -r 'echo PHP_MAJOR_VERSION, \".\", PHP_MINOR_VERSION, \"\\n\";'" 2>/dev/null | php_version)"
echo "this computer: $LOCAL_PHP, server: $SERVER_PHP"
[ -n "$SERVER_PHP" ] && [ "$LOCAL_PHP" = "$SERVER_PHP" ] \
    || { echo "ERROR: test with the PHP version the server runs (DEPLOY_PHP_DIR in $CONFIG)." >&2; exit 1; }

echo "== 3. Install and build"
composer install --no-interaction --no-progress --prefer-dist
npm ci --no-audit --no-fund
cp .env.example .env
rm -f database/database.sqlite public/hot bootstrap/cache/*.php
touch database/database.sqlite
php artisan key:generate
php artisan migrate --force
npm run build

echo "== 4. Tests"
LARAVEL_BYPASS_ENV_CHECK=1 npm test
php artisan test
npx playwright test

echo "== 5. Package"
# Committed files plus the build; secrets, databases, logs and caches can't get in.
git -c tar.umask=0022 archive --format=tar -o "$TMP/release.tar" "$COMMIT"
tar -rf "$TMP/release.tar" public/build
gzip -c "$TMP/release.tar" > "$TMP/release.tgz"
ls -lh "$TMP/release.tgz" | awk '{print $5}'

if [ "$CHECK_ONLY" = yes ]; then
    remote 'test -d ~/toolzy && test -f ~/toolzy/.env'
    echo "== check passed: tests are green and the server login works. Nothing was deployed."
    exit 0
fi

echo "== 6. Upload and deploy"
scp -q "${SSH_OPTS[@]}" -P "$PORT" "$TMP/release.tgz" scripts/cpanel/deploy.sh "$USER_NAME@$HOST:"
scp -q "${SSH_OPTS[@]}" -P "$PORT" scripts/cpanel/index.public_html.php "$USER_NAME@$HOST:index.public_html.php"
# Two empty lines: no new mail password or OpenPageRank key, so the server keeps the ones in its .env.
printf '\n\n' | remote 'bash ~/deploy.sh'

echo "== 7. Smoke test"
# A page passes only when it answers 200 with the site's own content. The host's firewall
# (Imunify360 at GoDaddy) sometimes answers with a "One moment, please..." check page that is
# also a 200, so the status alone proves nothing. When that page comes back, the same URL is
# fetched on the server itself, behind the firewall, and that answer is judged.
is_check_page() { grep -qiE 'Please wait while your request is being verified|One moment, please' "$1"; }
is_real_page() { grep -qE 'ILoveMyTools|<urlset|<sitemapindex' "$1"; }
SMOKE="$TMP/smoke.html"
sleep 30
for p in / /word-counter /fr/merge-pdf /sitemap.xml; do
    ok=0
    for try in 1 2 3; do
        code="$(curl -s -m 30 -o "$SMOKE" -w '%{http_code}' "https://ilovemytools.store$p" || true)"
        if [ "$code" = 200 ] && is_check_page "$SMOKE"; then
            echo "$p firewall check page (try $try): asking the server itself"
            # The path comes from the fixed list above, so it is safe inside the remote command.
            remote "curl -sk -m 30 -w '\n%{http_code}' --resolve ilovemytools.store:443:\$(hostname -i | awk '{print \$1}') 'https://ilovemytools.store$p'" > "$SMOKE" 2>/dev/null || true
            code="$(tail -n 1 "$SMOKE" | tr -d '\r')"
            where="on the server"
        else
            where="public"
        fi
        if [ "$code" = 200 ] && is_real_page "$SMOKE" && ! is_check_page "$SMOKE"; then
            echo "$p 200, real page, $where (try $try)"; ok=1; break
        fi
        echo "$p $code, not the real page, $where (try $try)"
        sleep 15
    done
    [ "$ok" = 1 ] || { echo "ERROR: $p is not answering 200 with the real page after the deploy." >&2; exit 1; }
done

echo "== 8. Caches and search engines"
CF_API_TOKEN="$(setting CF_API_TOKEN)"; CF_ZONE_ID="$(setting CF_ZONE_ID)"
if [ -n "$CF_API_TOKEN" ] && [ -n "$CF_ZONE_ID" ]; then
    export CF_API_TOKEN CF_ZONE_ID
    bash scripts/purge-cloudflare.sh || echo "WARNING: Cloudflare cache not purged."
else
    echo "WARNING: CF_API_TOKEN / CF_ZONE_ID are not in $CONFIG: Cloudflare cache not purged."
fi
node scripts/indexnow.mjs || echo "WARNING: IndexNow failed."
node scripts/warm-cache.mjs || echo "WARNING: page cache not fully refilled."

echo "== deployed $(git log -1 --format='%h %s')"
exit 0
}
