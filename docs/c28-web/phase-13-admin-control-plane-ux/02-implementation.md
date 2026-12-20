# Phase 13 — Admin Control Plane UX Overhaul & Site Settings Bug Fix (`02-implementation.md`)

**Date:** 2026-12-21  
**Phase:** `phase-13-admin-control-plane-ux`

---

## 1. Root Bug Fixed

- **Site Settings Textarea Blank on Reopen (`SiteSettingResource`):**
  - Previously, `Textarea::make('value')` and `FileUpload::make('value')` shared the same Livewire state key (`value`), causing Filament's `FileUpload` hydration hook to wipe saved plain-text strings whenever a text setting was opened.
  - Separated the uploader into `FileUpload::make('image_value')` and mapped `image_value` ↔ `value` in `EditSiteSetting` (`mutateFormDataBeforeFill` / `mutateFormDataBeforeSave`) and `CreateSiteSetting` (`mutateFormDataBeforeCreate`).

## 2. Admin Control Plane Upgrades

- **Full-Width Layout & Larger Typography (`AdminPanelProvider.php` + `resources/views/filament/admin/custom-styles.blade.php`):**
  - Enabled `MaxWidth::Full`, `sidebarCollapsibleOnDesktop()`, `font('Plus Jakarta Sans')`, and admin-only CSS refinement via `PanelsRenderHook::STYLES_AFTER` (strictly preserving `AGENTS.md`'s Script Isolation Rule — zero `resources/js/app.js` in `/admin`).
- **Top-Bar Brand Logo (`resources/views/filament/admin/brand-logo.blade.php`):**
  - Displays the C28 green 3-cube logo (`brand.logo_top` with `favicon.png` fallback) alongside **`C28 Control Plane`** and an emerald `STUDIO CMS` badge.
- **Rich Full-Width Dashboard:**
  - Upgraded `C28StatsOverview` to a 4-column full-width KPI grid with icons and clickable resource links.
  - Added `StudioQuickActionsWidget` (1-click cards for Brand/Founder/Contact, Case Studies, Testimonials, Lab Notes, and Live Website).
  - Added `LatestInquiriesWidget` (live table of recent consultation & mentorship inquiries with status badges and 1-click Review action).
- **Clear, Self-Explanatory Site Settings + 1-Page `Brand, Founder & Contact` Screen:**
  - Created `app/Filament/Pages/StudioIdentity.php` (`/admin/studio-identity`) organized into 4 plain-English tabs (*Brand & Logos*, *Homepage Hero*, *Founder & About C28*, *Contact & Social*) with clear descriptions of where every field appears.
  - Upgraded `SiteSettingResource` with plain-English setting titles (`metaForKey()`), website-location helper text, grouped sections, and a live **Current Value** preview column.
