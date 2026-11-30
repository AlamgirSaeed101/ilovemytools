# Cloudflare setup notes

The site runs on Apache shared hosting (GoDaddy cPanel) behind Cloudflare.

## Caching

| Response | Cache-Control sent by Laravel | Where it is set |
|---|---|---|
| HTML pages | `public, max-age=600, s-maxage=86400` (browser 10 min, Cloudflare 1 day) | `PageController::PAGE_CACHE`, `GuideController::PAGE_CACHE` |
| `/build/*` (hashed CSS/JS/fonts/images) | `public, max-age=31536000, immutable` | `public/.htaccess` |
| Other static files (images, icons, fonts) | `public, max-age=604800` | `public/.htaccess` |
| `/api/*` | `no-store, private` | `App\Http\Middleware\ApiNoStore` |
| 404 pages | `no-cache, private`, status 404, `noindex, follow` | Laravel's error page |

Public HTML sets no cookies (sessions, CSRF and cookie middleware are removed from the web group in
`bootstrap/app.php`), so Cloudflare can cache it.

**Dashboard setting to check:** Caching → Configuration → **Browser Cache TTL** must be
**"Respect Existing Headers"**. On 30 Nov 2026 Cloudflare was rewriting the HTML browser cache from
the server's `max-age=600` to `max-age=14400` (4 hours), which is this setting.

After every deploy, `scripts/purge-cloudflare.sh` empties the Cloudflare cache (see below).

## Cache purge on deploy

`scripts/purge-cloudflare.sh` (Linux/macOS/Git Bash, used by GitHub Actions) and
`scripts/purge-cloudflare.ps1` (Windows PowerShell) read `CF_API_TOKEN` and `CF_ZONE_ID` from the
environment, or from the project's `.env` file when they are not set. The token needs only the
"Zone → Cache Purge" permission for this zone. Never commit the values.

- No arguments: purge everything.
- With URLs: purge only those (sent in batches of 30), always plus `/sitemap.xml` and `/llms.txt`.

GitHub Actions runs it as the last step of `.github/workflows/deploy.yml` when the repository
secrets `CF_API_TOKEN` and `CF_ZONE_ID` exist (Settings → Secrets and variables → Actions); without
them the step is skipped with a warning.

## Real visitor IP

Cloudflare connects to the server from its own addresses and sends the visitor's IP in the
`CF-Connecting-IP` header. `App\Http\Middleware\CloudflareClientIp` (first in the middleware stack)
puts that IP into `REMOTE_ADDR` when, and only when, the request comes from one of Cloudflare's
ranges (`config/cloudflare.php`). So `$request->ip()` is the visitor everywhere: the What Is My IP
tool, rate limits and Laravel logs. Calls straight to the server cannot spoof it.

### Apache access logs (optional, needs the host)

Laravel already sees the right IP. For Apache's own access logs to show it too, Apache needs
`mod_remoteip`. Shared hosting does not allow server-level modules or `RemoteIPTrustedProxy` in
`.htaccess`, so ask GoDaddy support (or do this on a VPS) to add to the server config:

```apache
LoadModule remoteip_module modules/mod_remoteip.so
RemoteIPHeader CF-Connecting-IP
# Cloudflare ranges from https://www.cloudflare.com/ips/
RemoteIPTrustedProxy 173.245.48.0/20 103.21.244.0/22 103.22.200.0/22 103.31.4.0/22
RemoteIPTrustedProxy 141.101.64.0/18 108.162.192.0/18 190.93.240.0/20 188.114.96.0/20
RemoteIPTrustedProxy 197.234.240.0/22 198.41.128.0/17 162.158.0.0/15 104.16.0.0/13
RemoteIPTrustedProxy 104.24.0.0/14 172.64.0.0/13 131.0.72.0/22
RemoteIPTrustedProxy 2400:cb00::/32 2606:4700::/32 2803:f800::/32 2405:b500::/32
RemoteIPTrustedProxy 2405:8100::/32 2a06:98c0::/29 2c0f:f248::/32
# and use %a instead of %h in the LogFormat
```

When Cloudflare changes its ranges, update both `config/cloudflare.php` and this list.
