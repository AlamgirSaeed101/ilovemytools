# ILoveMyTools (ilovemytools.store)

Free online tools site: Laravel 12 (PHP 8.5) serves SEO pages and a small JSON API; React 19 + React Router + Tailwind v4 (Vite) runs the tools in the browser. Languages: en (root), es, pt, fr, de, it (URL prefix `/es/...`).

- How the project is built, SEO rules and tool specs: `TOOLS_SPEC_PROMPT.md`
- Daily improvement routine, rules and backlog: `docs/ROUTINE.md`
- Deploys run from the owner's computer with `bash scripts/deploy.sh` (owner decision, 16 Dec 2026). When you finish a site change the owner asked for in a session on that computer, push it to `main` and then deploy it without asking again (owner decision, 17 Dec 2026); skip the deploy when only docs or local scripts changed. Scheduled routines and cloud sessions never deploy. It deploys `origin/main` over SSH after all tests pass; `--check` does everything except the deploy. There are no GitHub Actions: pushing to `main` does not publish. Never skip its tests, use SSH for anything the owner didn't ask for, or touch secrets (`.env`, `.env.deploy`).

Commands:
- `npm run build` · `npm test` (Vitest) · `php artisan test` (PHPUnit) · `npx playwright test` (e2e, needs a build and Chrome)
- `node scripts/i18n-extract.mjs` regenerates `lang/keys.json` after adding `t('...')` strings.
- `node scripts/measure-panels.mjs` (with a build served on :8123) re-measures each tool's panel height into `resources/data/tool-panels.json` after adding a tool or changing its layout; the page reserves that height so it doesn't jump (CLS).
