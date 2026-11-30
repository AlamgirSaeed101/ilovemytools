#!/usr/bin/env bash
# Empty Cloudflare's cache for ilovemytools.store after a deploy.
#
#   scripts/purge-cloudflare.sh                 purge everything
#   scripts/purge-cloudflare.sh /merge-pdf ...  purge only these URLs (paths or full URLs), in
#                                               batches of 30, always plus /sitemap.xml and /llms.txt
#
# Reads CF_API_TOKEN and CF_ZONE_ID from the environment, or from the project's .env file when they
# are not set. The token needs only "Zone > Cache Purge" for this zone. It is never printed, and it
# is passed to curl on stdin so it doesn't show up in the process list.
set -euo pipefail

SITE="https://ilovemytools.store"
ROOT="$(cd "$(dirname "$0")/.." && pwd)"

read_env() { # read_env NAME: value from .env (no quotes, no export), empty if absent
    [ -f "$ROOT/.env" ] || return 0
    sed -n "s/^[[:space:]]*$1[[:space:]]*=[[:space:]]*//p" "$ROOT/.env" | tail -n 1 | tr -d '\r' | sed -e 's/^["'\'']//' -e 's/["'\'']$//'
}

CF_API_TOKEN="${CF_API_TOKEN:-$(read_env CF_API_TOKEN)}"
CF_ZONE_ID="${CF_ZONE_ID:-$(read_env CF_ZONE_ID)}"

missing=()
[ -n "$CF_API_TOKEN" ] || missing+=("CF_API_TOKEN")
[ -n "$CF_ZONE_ID" ] || missing+=("CF_ZONE_ID")
if [ ${#missing[@]} -gt 0 ]; then
    echo "ERROR: ${missing[*]} not set. Add it to the environment or to $ROOT/.env (see .env.example)." >&2
    exit 2
fi

purge() { # purge JSON_BODY
    local response
    response="$(printf 'Authorization: Bearer %s\n' "$CF_API_TOKEN" | curl -sS -m 60 -X POST \
        "https://api.cloudflare.com/client/v4/zones/$CF_ZONE_ID/purge_cache" \
        -H @- -H 'Content-Type: application/json' --data "$1")" || {
        echo "ERROR: could not reach the Cloudflare API." >&2
        exit 1
    }
    if ! printf '%s' "$response" | grep -Eq '"success"[[:space:]]*:[[:space:]]*true'; then
        echo "ERROR: Cloudflare refused the purge. Response:" >&2
        printf '%s\n' "$response" >&2
        exit 1
    fi
}

if [ $# -eq 0 ]; then
    purge '{"purge_everything":true}'
    echo "Cloudflare cache purged (everything)."
    exit 0
fi

# Full URLs, de-duplicated, with the sitemap and llms.txt always included.
urls=()
for u in "$@" "/sitemap.xml" "/llms.txt"; do
    case "$u" in
        http://* | https://*) ;;
        /*) u="$SITE$u" ;;
        *) u="$SITE/$u" ;;
    esac
    case " ${urls[*]-} " in *" $u "*) ;; *) urls+=("$u") ;; esac
done

total=${#urls[@]}
for ((i = 0; i < total; i += 30)); do
    batch=("${urls[@]:i:30}")
    json=$(printf '"%s",' "${batch[@]}")
    purge "{\"files\":[${json%,}]}"
done
echo "Cloudflare cache purged for $total URL(s)."
