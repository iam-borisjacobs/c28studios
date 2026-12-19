# Phase 11 — Multi-Page Architecture & Decluttered Homepage (`01-design-review.md`)

**Status:** Stage A — Design Review (Awaiting User Approval)  
**Date:** 2026-12-19  
**Project:** C28 — Software & Cloud Engineering (`c28studios`)

---

## 1. Problem Statement & Goal

The current homepage (`resources/views/welcome.blade.php`, 1,182 lines) stacks **11 full-length sections** onto a single scrollable page (`/`), creating heavy vertical clutter. Every major nav item (`/ Services`, `/ Blueprint`, `/ Projects`, `/ Pricing`, `/ Lab Notes`) currently points to `#anchors` on `/` instead of dedicated pages.

**Goal:**
- Transform `/` into a **lean, breathable executive summary page** (5 focused sections, ~60% shorter) while keeping the hero, dual-theme floating 3D cubes, and clear navigation into each discipline.
- Move the deep interactive explorers, code configs, full project/post archives, pricing breakdowns, scenarios, FAQs, and full scoping intake form onto their **own dedicated pages** with cohesive architectural styling matching `/mentorship`.
- Keep **100% of Filament v3 CMS data** (`Service`, `Project`, `PricingTier`, `Post`, `Faq`, `SiteSetting`, `Inquiry`) live and dynamic across every page, preserving `AGENTS.md`'s 4-tier service hierarchy, 5 content categories, and Client Production vs. Lab Demonstration distinction.

---

## 2. Information Architecture & Route Map

| Route | Name | Controller / View | Content & Role |
| :--- | :--- | :--- | :--- |
| **`/`** | `home` | `HomeController@index` → `welcome.blade.php` | **Summarized Homepage (5 clean sections):**<br>1. Architectural Hero + Dual-Theme Floating 3D Cube Viewport + Stack/Metrics bar.<br>2. **4-Tier Services Overview** (concise 4-card summary of `01 DevOps & Cloud`, `02 DevSecOps`, `03 Software Dev`, `04 Website Dev` + CTA to `/services`).<br>3. **Featured Work & Lab Snapshot** (up to 3 compact cards with mandatory `Production Client Work` / `C28 Lab Demonstration` badge + CTA to `/projects`).<br>4. **Latest Lab Notes & Mentorship Strip** (3 compact walkthrough links → `/insights` + concise Mentorship callout → `/mentorship`).<br>5. **Final Conversion CTA** ("Book a Consultation" modal + link to `/pricing` and `/contact`). |
| **`/services`** | `services.index` | `PageController@services` → `pages/services.blade.php` | Full 4-Tier Connected Studio breakdown (with deliverables & Builder blocks), Interactive 4-Tab **Live Control Plane Console**, **Production Code Artifact Inspector** (`deploy-production.yml`, `Dockerfile`, `nginx.conf`), and **Founder Bottleneck Scenarios**. |
| **`/blueprint`** | `blueprint.index` | `PageController@blueprint` → `pages/blueprint.blade.php` | Dedicated **10-Step Localhost-to-Production Blueprint** interactive explorer (`01 Web App Code` → `10 Live Ops`) with terminal commands, deliverables, and outcomes. |
| **`/projects`** | `projects.index` | `ProjectController@index` → `projects/index.blade.php` | Complete **Projects & Lab Demonstrations Archive** with client-side filter pills (`All`, `Production Client Work`, `C28 Lab Demonstration`) linking to existing `/projects/{project:slug}` detail pages. |
| **`/pricing`** | `pricing.index` | `PageController@pricing` → `pages/pricing.blade.php` | **Transparent Engagement & Pricing** (Fixed-Scope Sprints / Monthly Retainers toggle) + **Technical & Engagement FAQ Accordion** (with `FAQPage` JSON-LD). |
| **`/insights`** | `posts.index` | `PostController@index` → `posts/index.blade.php` | Complete **Engineering Walkthroughs & Lab Notes Archive** with filter pills across all 5 `AGENTS.md` categories linking to existing `/insights/{post:slug}` detail pages. |
| **`/mentorship`** | `mentorship` | `MentorshipController@index` → `mentorship/index.blade.php` | Unchanged — existing Practical Web Development Mentorship page. |
| **`/contact`** | `contact` | `PageController@contact` → `pages/contact.blade.php` | Dedicated **Scope & Consultation Intake** page hosting the full `#consultation` form (`POST /inquiries` with CSRF, `throttle:5,1`, honeypot, XSS validation), direct studio channels, and quick process expectations. *(Global "Book a Consultation" modal remains available on every page.)* |

---

## 3. Navigation, Footer, Controllers & SEO Updates

1. **Header & Mobile Drawer (`resources/views/layouts/app.blade.php`):**
   - Replace `#services`, `#blueprint`, `#projects`, `#engagement`, `#insights` hash anchors with real routes: `route('services.index')`, `route('blueprint.index')`, `route('projects.index')`, `route('pricing.index')`, `route('posts.index')`, `route('mentorship')`, plus active-state highlighting via `request()->routeIs(...)`.
   - Update footer links to route cleanly to `/services`, `/blueprint`, `/projects`, `/pricing`, `/insights`, `/mentorship`, and `/contact`.
2. **Controllers (`app/Http/Controllers/Public/`):**
   - Create `PageController` (`services`, `blueprint`, `pricing`, `contact`) reusing `HomeController::resolveSettings()` and shared defaults/artifact helpers.
   - Add `index()` to `ProjectController` and `PostController`.
   - Slim `HomeController@index` queries (only active services, up to 3 featured/published projects, up to 3 latest posts, and settings).
   - Update `InquiryController@store` HTML redirect from `route('home') . '#consultation'` to `route('contact') . '#consultation'` (and `bootstrap/app.php` `TokenMismatchException` fallback).
3. **Interactive JS (`resources/js/app.js`):**
   - Existing interactive controllers (Console tabs, Artifact tabs, Blueprint steps, Pricing billing toggle, FAQ accordion, Consultation form) remain guarded by element existence and work automatically on their dedicated pages.
   - Add lightweight filter pill helpers for `/projects` (filter by `data-work-type`) and `/insights` (filter by `data-category`).
4. **SEO & Discovery (`SeoController.php`):**
   - Add `/services`, `/blueprint`, `/projects`, `/pricing`, `/insights`, and `/contact` to `/sitemap.xml` and `/llms.txt`.
   - Emit per-page `<title>`, `<meta name="description">`, `<link rel="canonical">`, and `BreadcrumbList` / domain JSON-LD (`ProfessionalService` on `/`, `FAQPage` on `/pricing`, `ContactPage` on `/contact`).
5. **Visual System:**
   - Every dedicated page uses the exact same architectural split/boxed hairline header + crosshair grid rhythm, dark (`#181818` / obsidian) & light (`html.theme-light`) theme support, Plus Jakarta Sans + JetBrains Mono typography, and zero new frontend frameworks.

---

## 4. Verification Plan (Stage C)

- Update `PublicFrontendTest`, `SecurityAndSeoTest`, and `LeadCaptureInquiryTest` to cover the decluttered homepage and all 6 new dedicated routes (`/services`, `/blueprint`, `/projects`, `/pricing`, `/insights`, `/contact`), live CMS updates, sitemap/llms entries, and inquiry redirects.
- Run full `php artisan test --no-ansi` and `npm run build` and verify zero failures.

---

**Stage A Hard Stop:** Awaiting explicit user approval to proceed with Stage B implementation.
