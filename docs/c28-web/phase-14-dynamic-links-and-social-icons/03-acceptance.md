# Phase 14 — Dynamic Founder Links, Custom Icons & Header/Footer Social Media (`03-acceptance.md`)

**Status:** Accepted — Ready for Stage E (Git Delivery upon user authorization)  
**Date:** 2026-12-25  
**Project:** C28 — Software & Cloud Engineering (`c28studios`)

---

## 1. Acceptance Checklist

| Requirement | Status | Evidence |
| --- | --- | --- |
| Unlimited custom-named Founder links in `/admin/studio-identity` | Passed | `Repeater::make('founder_links')` in `StudioIdentity.php` + `AdminCmsResourcesTest` |
| Per-link custom icon selector (16 vector icons, zero external CDN) | Passed | `resources/views/components/social-icon.blade.php` + `HomeController::socialIconOptions()` |
| Drag-to-reorder & backwards-compatible hydration from existing GitHub/LinkedIn URLs | Passed | `HomeController::resolveFounderLinks()` and `resolveSocialLinks()` |
| Social media icons pinned in sticky top header with per-link toggle | Passed | `#c28HeaderSocialLinks` in `resources/views/layouts/app.blade.php` + `show_in_header` toggle |
| Social media links rendered in mobile drawer, footer, and `/contact` | Passed | `layouts/app.blade.php` + `pages/contact.blade.php` + `PublicFrontendTest` |
| Strict URL scheme allowlist (`https://`, `http://`, `mailto:`, `tel:`) blocking `javascript:` & `data:` | Passed | `HomeController::sanitizeLinkUrl()` + `PublicFrontendTest` |
| Escaped Blade output (`{{ ... }}`) & Script Isolation Rule preserved | Passed | Zero `{!! !!}` on user-supplied link strings; `/admin` untouched by `resources/js/app.js` |
| Production Vite build (`npm run build`) | Passed | Built `app--jdgAiSJ.css` (47.99 kB) & `app-B0VlNRr9.js` (138.24 kB) in 5.22s |
| Automated test suite (`php artisan test --no-ansi`) | Passed | **48 passed (522 assertions)**, exit code `0` |

---

## 2. Deployment Note for Live cPanel (`c28studios.dev`)

- Because no database migration is required (`founder.links` and `social.links` store JSON in the existing `site_settings` table), existing saved `founder.github_url` and `founder.linkedin_url` values will automatically appear inside the new Repeater the moment `/admin/studio-identity` is opened.
- Because new Tailwind utility classes (`w-3.5`, `h-3.5`, `gap-1.5`, `gap-2.5`, `gap-3.5`, `pr-1.5`, `mr-0.5`, `xl:gap-6`) were compiled into `public/build/`, upload the refreshed `public/build/` assets alongside pulling the Git commit on cPanel (fallback `width="16" height="16"` attributes are also baked onto every SVG so icons never oversize even before CSS cache refresh).
