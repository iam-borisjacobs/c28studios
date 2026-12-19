# Phase 11 — Multi-Page Architecture & Decluttered Homepage (`02-implementation.md`)

**Date:** 2026-12-19  
**Phase:** `phase-11-multi-page-architecture`

---

## 1. Summary of Architectural Changes

- **Homepage (`/` — `resources/views/welcome.blade.php`):** Reduced from 1,182 lines (11 stacked full sections) to a crisp 5-section executive overview (~350 lines):
  1. Architectural Hero + Dual-Theme Floating 3D Cube Viewport + Stack/Metrics Strip
  2. Concise 4-Tier Services Summary Grid (linking to `/services`)
  3. Featured Work & Lab Snapshot (up to 3 compact cards preserving mandatory `Production Client Work` / `C28 Lab Demonstration` badges, linking to `/projects` and `/projects/{slug}`)
  4. Recent Lab Notes (3 compact rows linking to `/insights/{slug}`) + Quick Cards for `/blueprint` and `/mentorship`
  5. Clean Final CTA Strip linking to `/pricing`, `/contact`, and the global Consultation Modal
- **Six New Dedicated Public Pages:**
  - `/services` (`pages/services.blade.php`) — Full 4-Tier Studio breakdown, Interactive Live Control Plane Console, Production Code Artifact Inspector, and Founder Bottleneck Scenarios.
  - `/blueprint` (`pages/blueprint.blade.php`) — Dedicated 10-Step Localhost-to-Production interactive blueprint explorer.
  - `/projects` (`projects/index.blade.php`) — Full Projects & Lab Demonstrations archive with client-side `work_type` filter pills (`All`, `Production Client Work`, `C28 Lab Demonstration`).
  - `/pricing` (`pages/pricing.blade.php`) — Fixed-Scope Sprints & Ongoing Engineering Retainers toggle + Technical & Engagement FAQ Accordion (`FAQPage` JSON-LD).
  - `/insights` (`posts/index.blade.php`) — Full Engineering Walkthroughs archive filterable across all 5 `AGENTS.md` categories.
  - `/contact` (`pages/contact.blade.php`) — Full Architecture Scoping & Consultation Intake form (`POST /inquiries`) + direct studio channels (`ContactPage` JSON-LD).
- **Navigation, Breadcrumbs, Redirects & SEO:**
  - Updated top navbar, mobile drawer, and footer in `resources/views/layouts/app.blade.php` from `/#anchors` to dedicated routes with active-route highlighting.
  - Updated breadcrumbs in `projects/show.blade.php` and `posts/show.blade.php` to link to `/projects` and `/insights`.
  - Updated `InquiryController@store` and `bootstrap/app.php` `TokenMismatchException` fallback to redirect to `/contact#consultation`.
  - Added `/services`, `/blueprint`, `/projects`, `/pricing`, `/insights`, and `/contact` to `/sitemap.xml` and `/llms.txt` in `SeoController.php`.
  - Added `window.c28FilterProjects` and `window.c28FilterPosts` in `resources/js/app.js` and recompiled Vite production assets (`public/build/`).
