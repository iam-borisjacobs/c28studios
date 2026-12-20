# Phase 13 — Admin Control Plane UX Overhaul & Site Settings Bug Fix (`01-design-review.md`)

**Status:** Stage A — Design Review (Awaiting User Approval)  
**Date:** 2026-12-21  
**Project:** C28 — Software & Cloud Engineering (`c28studios`)

---

## 1. Root Causes Identified From Admin Screenshots

1. **Blank Textarea Bug in Site Settings (`SiteSettingResource.php:77 & 84`):**
   - `Textarea::make('value')` and `FileUpload::make('value')` share the exact same form field name (`value`). When opening any `text` setting (such as `brand.logo_text`), Filament's `FileUpload` component hydrates after `Textarea` and wipes the text string because it expects an uploaded file path array — making saved text disappear from the input box!
2. **Cramped Center Column & Small Typography:**
   - Filament v3 defaults to `maxContentWidth('7xl')`, leaving large blank margins on wide desktop monitors and small default text sizing across tables, labels, and stat cards.
3. **Missing Brand Logo in Top Bar:**
   - `AdminPanelProvider` only renders plain text (`C28 Control Plane`) with no C28 logo icon.
4. **Scanty Dashboard:**
   - The Dashboard only displays a small Welcome box + 5 stat cards with large empty whitespace below.
5. **Unclear Technical Setting Keys:**
   - `Site Settings` lists raw keys (`brand.logo_text`, `blueprint.steps`, `hero.console_tabs`) without showing their **Current Value**, human-friendly names, or a clear one-screen visual settings page explaining what each option controls on the live site.

---

## 2. Planned Fixes & Enhancements

### A. Fix the Saved-Value Disappearing Bug (`SiteSettingResource` + `EditSiteSetting` / `CreateSiteSetting`)
- Rename the image uploader field from `FileUpload::make('value')` to **`FileUpload::make('image_value')`** (completely eliminating the state collision with `Textarea::make('value')`).
- Map `image_value` ↔ `value` cleanly in `EditSiteSetting` (`mutateFormDataBeforeFill` / `mutateFormDataBeforeSave`) and `CreateSiteSetting` (`mutateFormDataBeforeCreate`).
- Add a dedicated regression test verifying editing & reopening a `text` `SiteSetting` preserves and displays its saved value in the form!

### B. Full-Width Layout, Larger Readable Typography & Top-Bar Brand Logo (`AdminPanelProvider`)
- Set `->maxContentWidth(MaxWidth::Full)`, `->sidebarCollapsibleOnDesktop()`, and `->font('Plus Jakarta Sans')`.
- Add a custom top-bar brand logo Blade view (`resources/views/filament/admin/brand-logo.blade.php`) displaying the C28 green 3-cube logo (`brand.logo_top` or `favicon.png`) beside **`C28 Control Plane`** + a crisp emerald `STUDIO CMS` badge.
- Inject lightweight, admin-only CSS via `FilamentView::registerRenderHook('panels::styles.after', ...)` (strictly respecting `AGENTS.md`'s Script Isolation Rule — zero `resources/js/app.js` loaded in `/admin`):
  - Larger, sharper admin typography (`15px` body/inputs/table cells, larger card values, bolder headings).
  - Richer card elevation, cleaner padding, and full-width utilization across every admin view.

### C. Rich, Useful Admin Dashboard (No Empty Space)
- Upgrade `C28StatsOverview` with icons, clickable links to each resource, and balanced full-width grid columns (`4` cards per row or crisp full-width layout).
- Add **`LatestInquiriesWidget`** (full-width live table showing recent consultation/mentorship inquiries with status badges, prospect name/company, requested service, timestamp, and 1-click **Review** action).
- Add **`StudioQuickActionsWidget`** (clean visual control bar giving 1-click shortcuts to *Brand & Founder Settings*, *Publish Case Study*, *Add Client Testimonial*, *Write Lab Note*, and *Open Live Website ↗*).

### D. Clear, Self-Explanatory Site Settings + Dedicated 1-Page "Brand, Founder & Contact" Screen
- **New `StudioIdentity` Filament Page (`/admin/studio-identity`)** under `Site Configuration` (sorted first!):
  - Clean tabbed/sectioned form with plain-English headings and exact **"Where this appears"** helper text:
    1. **Brand & Logos:** Studio Name, Header Logo Image (with live preview), Footer Logo Image (with live preview), Fallback Badge Text (*clearly explained: only shown when no logo image is uploaded*), Default Theme (`Dark` / `Light` / `System`).
    2. **Homepage Hero:** Eyebrow Badge, Main H1 Headline, Supporting Paragraph, Primary CTA Button Text.
    3. **Founder / About C28 Studios:** Founder Name, Role Title, Portrait Photo Upload, Intro Bio, Technical Background, GitHub URL, LinkedIn URL.
    4. **Contact & Social:** Studio Email, Phone Number, Official Website, GitHub Repo URL.
- **Upgraded `SiteSettingResource` Table & Form (Renamed "All Site Settings (Advanced)"):**
  - Displays a human-friendly **Setting Name** + **Where It Appears** subtitle alongside the key.
  - Adds a **Current Value** column (live text preview, image thumbnail, or JSON item count badge) and groups rows cleanly by section (`Brand Identity`, `Founder & About`, `Hero Section`, `Contact Info`, etc.).
  - Adds an explicit info banner on the Edit screen explaining what the setting controls on `c28studios.dev`.

---

## 3. Verification Plan (Stage C)

- Add/update tests in `tests/Feature/AdminCmsResourcesTest.php`:
  - Verify `EditSiteSetting` hydrates and preserves saved `text` values (regression test for the `FileUpload`/`Textarea` collision bug!).
  - Verify `/admin/studio-identity` returns `403` for non-admins, `200` for admins, and saves Brand/Founder/Contact settings live to `site_settings`.
  - Verify updated Dashboard widgets (`C28StatsOverview`, `LatestInquiriesWidget`, `StudioQuickActionsWidget`) and custom brand logo render cleanly.
- Run full `php artisan test --no-ansi`.

---

**Stage A Hard Stop:** Awaiting explicit user approval to proceed with Stage B implementation.
