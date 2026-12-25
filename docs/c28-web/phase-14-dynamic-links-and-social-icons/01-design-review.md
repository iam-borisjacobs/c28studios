# Phase 14 — Dynamic Founder Links, Custom Icons & Header/Footer Social Media (`01-design-review.md`)

**Status:** Stage A — Design Review (Awaiting User Approval)  
**Date:** 2026-12-25  
**Project:** C28 — Software & Cloud Engineering (`c28studios`)

---

## 1. Objective

Give the studio owner unlimited, self-serve control over both **Founder profile links** (on the homepage *About C28 Studios* card) and **Studio social media links** (in the top header bar, mobile menu, footer, and `/contact` page) from `/admin/studio-identity` — allowing any custom label, URL, ordering, and matching vector icon with zero external icon dependencies.

---

## 2. Planned Architecture

### A. Shared Inline SVG Icon Library (`resources/views/components/social-icon.blade.php`)
- Pure inline SVG Blade component (`currentColor`, dark + light theme compatible, zero CDN/SRI risk) supporting 16 curated icons:
  - **Social & Community:** `github`, `linkedin`, `x` (X / Twitter), `youtube`, `instagram`, `tiktok`, `facebook`, `whatsapp`, `telegram`, `discord`
  - **Publishing & Utility:** `medium`, `globe` (Website / Portfolio), `mail` (Email), `calendar` (Booking), `code` (Projects / Dev), `link` (Generic External Link)
- **URL Safety Guardrail:** Every dynamic link rendered in Blade strictly validates allowed schemes (`https://`, `http://`, `mailto:`, `tel:`), rejecting `javascript:` or malformed strings.

### B. Dynamic Founder Links (`founder.links` JSON `SiteSetting`)
- Inside `/admin/studio-identity` → **Founder & About C28** tab:
  - Add a drag-reorderable **`Repeater::make('founder_links')`** with:
    - **Link Label** (any custom name, e.g. `"GitHub Profile"`, `"LinkedIn"`, `"Follow on X"`, `"YouTube Channel"`, `"My Resume"`)
    - **Icon** (dropdown selector across all 16 icons)
    - **URL** (supports `https://`, `mailto:`, `tel:`)
  - Automatically hydrates from existing `founder.github_url` & `founder.linkedin_url` if `founder.links` has not been saved yet, so existing links never disappear.
- On `welcome.blade.php` (*About C28 Studios* card): renders each link as a crisp button showing `<x-social-icon>` + custom label + `→`.

### C. Studio Social Media Links in Top Header, Mobile Drawer, Footer & `/contact` (`social.links` JSON `SiteSetting`)
- Inside `/admin/studio-identity` → **Contact & Social** tab:
  - Add a drag-reorderable **`Repeater::make('social_links')`** with:
    - **Platform / Custom Label** (used for accessible `aria-label`, tooltip `title`, and footer link label)
    - **Icon** (16-icon picker)
    - **URL**
    - **Show in Top Header** toggle (default `true`, lets you keep the header crisp with your top 3–5 icons while listing more in the footer!)
  - Automatically hydrates with the studio GitHub link when `social.links` is empty.
- **Top Header Placement (`resources/views/layouts/app.blade.php`):**
  - Renders compact, accessible icon buttons (`w-8 h-8`, subtle hairline border matching the Theme button) cleanly in the right action group of the sticky header on desktop (`xl:inline-flex`), inside the mobile drawer, in the footer brand column, and on `/contact`.

### D. Seeder, Site Settings Meta & Tests
- Add `founder.links` and `social.links` metadata to `SiteSettingResource::metaForKey()` and defaults to `HomeController::resolveSettings()` + `C28ContentSeeder`.
- Update `AdminCmsResourcesTest` & `PublicFrontendTest` to verify saving arbitrary custom-labeled links + icons in `StudioIdentity`, rendering their SVG icons in the top header & About card, and blocking unsafe `javascript:` URLs.

---

**Stage A Hard Stop:** Awaiting explicit user approval to proceed with Stage B implementation.
