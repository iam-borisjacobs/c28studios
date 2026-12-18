# Phase 10 — cPanel Git™ Version Control Deployment (`01-design-review.md`)

**Status:** Stage A — Design Review (Awaiting User Approval)  
**Date:** 2026-12-18  
**Project:** C28 — Software & Cloud Engineering (`c28studios`)  
**Target Environment:** cPanel Shared Hosting (`maxihold` / `/home/maxihold/c28studios.dev/`)

---

## 1. Objective & Alignment with `AGENTS.md`

Connect the `c28studios` Laravel 12 + Filament v3 + Vite repository to cPanel **Git™ Version Control** for direct `main`-branch deployment to `/home/maxihold/c28studios.dev/`, matching the studio's existing cPanel workflow while respecting all security and architectural guardrails in `AGENTS.md`:
- **Secret Hygiene:** Live `.env` on cPanel must never be committed to Git or overwritten during deploys.
- **Laravel 12 Runtime:** `.cpanel.yml` must resolve cPanel's PHP 8.2+ (`ea-php83` / `ea-php82`) CLI binary rather than assuming default `php` is 8.2+.
- **Document Root:** cPanel domain Document Root points directly to `/home/maxihold/c28studios.dev/public`.

---

## 2. Architecture & Planned Files

| File | Action | Purpose |
| :--- | :--- | :--- |
| `.cpanel.yml` | Create | cPanel Git™ Version Control deployment tasks targeting `DEPLOYPATH=/home/maxihold/c28studios.dev`. |
| `.env.cpanel.example` | Create | Safe cPanel production environment template (`DB_HOST=127.0.0.1`, `database` session/cache/queue drivers, `APP_URL=https://c28studios.dev`, placeholder secrets only). |
| `tests/Feature/ProductionReadinessTest.php` | Update | Add automated assertions validating `.cpanel.yml` (`DEPLOYPATH`, PHP 8.2+ resolution, `filament:assets`, `storage:link`, `migrate --force`) and `.env.cpanel.example`. |
| `docs/c28-web/phase-10-cpanel-git-deployment/02-implementation.md` | Create (Stage D) | Implementation log and cPanel first-time setup / webhook guide. |
| `docs/c28-web/phase-10-cpanel-git-deployment/03-acceptance.md` | Create (Stage D) | Verification results and acceptance sign-off. |

---

## 3. `.cpanel.yml` Execution Design

1. **Preserve `.env`:** Copy tracked files with `/bin/cp -R * $DEPLOYPATH` (in bash, `*` skips dotfiles, so `/home/maxihold/c28studios.dev/.env` is never overwritten).
2. **Writable Directories:** Ensure `storage/logs`, `storage/framework/{cache,sessions,views}`, `bootstrap/cache`, and `public/storage` exist with `775` permissions.
3. **PHP 8.2+ CLI Resolution:** Prefer `/opt/cpanel/ea-php83/root/usr/bin/php`, then `/opt/cpanel/ea-php82/root/usr/bin/php`, then `command -v php`.
4. **Dependencies & Assets:**
   - Run Composer (`--no-dev --no-interaction --prefer-dist --optimize-autoloader`) using the resolved PHP 8.2+ binary if Composer is available on cPanel.
   - Run `npm ci && npm run build` only if `npm` is available on cPanel (if Node.js is absent on shared hosting, `public/build/` is uploaded once or whenever frontend assets change via cPanel File Manager / SFTP).
   - Run `$PHP_BIN artisan filament:assets --no-interaction` so `/admin` CSS/JS assets are published into `public/css/filament` and `public/js/filament`.
5. **Laravel Bootstrap (guarded by `[ -f "$DEPLOYPATH/.env" ]`):**
   - `$PHP_BIN artisan storage:link`
   - `$PHP_BIN artisan migrate --force`
   - `$PHP_BIN artisan optimize:clear`
   - `$PHP_BIN artisan config:cache`, `route:cache`, `view:cache`

---

## 4. Verification Plan (Stage C)

- Run `php artisan test --no-ansi` (including new assertions in `ProductionReadinessTest`).
- Run `npm run build` to confirm frontend assets compile cleanly.
- Confirm `.env` is untracked and `.env.cpanel.example` contains placeholder values only.

---

**Stage A Hard Stop:** Awaiting explicit user approval to proceed with Stage B implementation.
