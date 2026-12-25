# Phase 14 — Dynamic Founder Links, Custom Icons & Header/Footer Social Media (`02-implementation.md`)

**Status:** Stage D — Implementation Complete & Verified  
**Date:** 2026-12-25  
**Project:** C28 — Software & Cloud Engineering (`c28studios`)

---

## 1. Summary of Changes

Implemented unlimited, self-serve dynamic link management with custom labels and per-link vector icons across both the Founder card and global Studio social media channels, managed directly from `/admin/studio-identity`.

### Files Created
- `resources/views/components/social-icon.blade.php` — Pure inline SVG Blade component (`currentColor`, explicit fallback `width`/`height` attributes, zero CDN dependencies) supporting 16 curated icons: `github`, `linkedin`, `x`, `youtube`, `instagram`, `tiktok`, `facebook`, `whatsapp`, `telegram`, `discord`, `medium`, `globe`, `mail`, `calendar`, `code`, and `link`.

### Files Modified
- `app/Http/Controllers/Public/HomeController.php`
  - Added `'social.links' => []` and `'founder.links' => []` defaults to `resolveSettings()`.
  - Added `socialIconOptions()` (16 icon labels), `sanitizeLinkUrl()` (strict allowlist for `https://`, `http://`, `mailto:`, `tel:`, rejecting `javascript:`, `data:`, and control characters), `resolveFounderLinks()` (with backwards-compatible fallback to `founder.github_url` & `founder.linkedin_url`), and `resolveSocialLinks()` (with `show_in_header` boolean flag and fallback to `social.github_url`).
- `app/Filament/Pages/StudioIdentity.php`
  - **Founder & About C28 Tab:** Replaced fixed GitHub/LinkedIn inputs with a drag-reorderable, collapsible, cloneable `Repeater::make('founder_links')` supporting arbitrary custom labels, 16-icon searchable dropdown, and validated URLs.
  - **Contact & Social Tab:** Added a drag-reorderable, collapsible, cloneable `Repeater::make('social_links')` with custom platform labels, 16-icon picker, validated URLs, and a **Top Header** (`show_in_header`) toggle.
  - Persists sanitized sequential JSON lists to `founder.links` and `social.links` while syncing legacy keys (`founder.github_url`, `founder.linkedin_url`, `social.github_url`) for SEO/backwards compatibility.
- `app/Filament/Resources/SiteSettingResource.php`
  - Registered plain-English labels and descriptions for `founder.links` and `social.links` in `metaForKey()`.
- `database/seeders/C28ContentSeeder.php`
  - Added idempotent `firstOrCreate` seeds for `founder.links` and `social.links`.
- `resources/views/welcome.blade.php`
  - Updated *About C28 Studios* founder card to render all configured `founder.links` with `<x-social-icon>`, custom label, and external-link attributes (`target="_blank" rel="noopener noreferrer"` for HTTP/HTTPS).
  - Enriched `Organization -> founder.sameAs` JSON-LD metadata from resolved HTTPS/HTTP founder links.
- `resources/views/layouts/app.blade.php`
  - Added `#c28HeaderSocialLinks` icon buttons (`w-8 h-8`, matching the architectural hairline aesthetic in Dark & Light modes) in the sticky top header bar for links where `show_in_header = true`.
  - Added a "Connect With C28" icon + label row inside `#c28MobileNav`.
  - Added `#c28FooterSocialLinks` icon + label chips in the footer brand column.
- `resources/views/pages/contact.blade.php`
  - Added a "Social & Engineering Channels" chip list with `<x-social-icon>` + custom labels inside the Direct Studio Channels card.
- `tests/Feature/AdminCmsResourcesTest.php` & `tests/Feature/PublicFrontendTest.php`
  - Updated `StudioIdentity` Livewire persistence test for `founder_links` and `social_links`.
  - Added end-to-end public frontend test verifying custom labels, SVG icons, `show_in_header` filtering between header and footer, `/contact` rendering, and strict stripping of `javascript:` / `data:` URL payloads.

---

## 2. Verification Results

- **`npm run build`:** Passed cleanly in `5.22s` (`public/build/manifest.json` 0.27 kB, `public/build/assets/app--jdgAiSJ.css` 47.99 kB, `public/build/assets/app-B0VlNRr9.js` 138.24 kB).
- **`php artisan view:clear --no-ansi`:** Compiled views cleared cleanly.
- **`php artisan test --no-ansi`:** **48 passed (522 assertions)**, exit code `0`, zero regressions.
