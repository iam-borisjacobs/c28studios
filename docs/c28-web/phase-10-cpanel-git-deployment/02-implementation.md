# Phase 10 — cPanel Git™ Version Control Deployment (`02-implementation.md`)

**Date:** 2026-12-18  
**Target Path:** `/home/maxihold/c28studios.dev` (Document Root: `/home/maxihold/c28studios.dev/public`)

---

## 1. Files Implemented

- [`.cpanel.yml`](../../../.cpanel.yml): Direct `main`-branch deployment script for cPanel **Git™ Version Control**.
- [`.env.cpanel.example`](../../../.env.cpanel.example): Shared-cPanel production environment template (placeholder credentials only).
- [`tests/Feature/ProductionReadinessTest.php`](../../../tests/Feature/ProductionReadinessTest.php): Added `test_cpanel_deployment_config_and_env_template_are_valid`.

---

## 2. One-Time cPanel Setup Guide

1. **Push `main` to GitHub** (once you authorize Stage E Git delivery).
2. **Set Domain Document Root & PHP Version in cPanel:**
   - In **Domains**, set `c28studios.dev`'s Document Root to `/home/maxihold/c28studios.dev/public`.
   - In **MultiPHP Manager**, select **PHP 8.2** (or **PHP 8.3**) for `c28studios.dev`.
3. **Create MySQL Database in cPanel:**
   - Open **MySQL® Database Wizard**, create a database and user, and grant **All Privileges**.
4. **Clone in cPanel Git™ Version Control:**
   - Open **Git™ Version Control → Create → Clone a Repository**:
     - **Clone URL:** `https://github.com/iam-borisjacobs/c28studios.git`
     - **Repository Path:** `repositories/c28studios`
     - **Repository Name:** `c28studios`
   - Go to **Manage → Pull or Deploy → Deploy HEAD Commit** (creates `/home/maxihold/c28studios.dev`).
5. **Create Live `.env` on cPanel:**
   - Copy `.env.cpanel.example` to `/home/maxihold/c28studios.dev/.env` via cPanel File Manager or Terminal.
   - Fill in `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, and `MAIL_*` credentials.
   - Generate `APP_KEY` and seed initial data from cPanel Terminal:
     ```bash
     cd /home/maxihold/c28studios.dev
     /opt/cpanel/ea-php82/root/usr/bin/php artisan key:generate
     /opt/cpanel/ea-php82/root/usr/bin/php artisan migrate --force
     /opt/cpanel/ea-php82/root/usr/bin/php artisan db:seed --force
     ```
6. **Frontend Vite Bundle (`public/build/`):**
   - If Node.js is installed on your cPanel account, `.cpanel.yml` automatically runs `npm ci && npm run build`.
   - If Node.js is not installed on cPanel, upload your local `public/build/` folder to `/home/maxihold/c28studios.dev/public/build/` via cPanel File Manager whenever `resources/css/` or `resources/js/` changes.
7. **Optional Auto-Deploy Webhook:**
   - Copy the **Auto-Deploy Webhook URL** from cPanel **Git™ Version Control → Manage → Pull or Deploy** and add it under **GitHub → Settings → Webhooks** (`application/json`).
