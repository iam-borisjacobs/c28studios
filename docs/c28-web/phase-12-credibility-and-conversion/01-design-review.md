# Phase 12 — Studio Credibility, Conversion UX & DevOps-First Positioning (`01-design-review.md`)

**Status:** Stage A — Design Review (Awaiting User Approval)  
**Date:** 2026-12-20  
**Project:** C28 — Software & Cloud Engineering (`c28studios`)

---

## 1. Objective & Alignment with `AGENTS.md`

Incorporate all 8 recommendations from the independent founder/client credibility review while strictly upholding `AGENTS.md`:
- **Zero Fabrication Policy:** Never seed fake testimonials, fake clients, or unverified client uptime claims.
- **4-Tier Service Hierarchy:** Emphasize `01 DevOps & Cloud Engineering` (Primary) and `02 DevSecOps Integration` (Secondary) visually over `03 Software Development` and `04 Website Development` (Supporting), and cleanly separate B2C Mentorship from B2B services.
- **Full Filament v3 CMS Control:** Founder profile, 4-type projects, challenges/verification context, testimonials, and simplified inquiries are all manageable from `/admin`.

---

## 2. Planned Changes (Mapped to Review Priorities 1–8)

### Priority 1 — Unmistakable 4-Type Project Classification & Verification Context
- Expand `Project::WORK_TYPES` (and `Post::WORK_TYPES`) while keeping existing database keys backwards-compatible:
  - `client_production` → **Client Case Study** (verified paying client delivery)
  - `engineering_project` → **Engineering Project** (studio-built production software/platforms)
  - `lab_demonstration` → **Lab Demonstration** (simulated infrastructure & DevOps pipeline demonstration)
  - `technical_research` → **Technical Research** (experimental implementation / architecture R&D)
- Add migration adding nullable `challenges_summary` (`text`) and `verification_context` (`string(500)`) to `projects`.
- Update `C28ContentSeeder`: classify C28's own platform dossier (`Full-Stack Web Platform & Hardened Cloud Control Plane`) honestly as `engineering_project` (`Engineering Project`), and populate transparent `verification_context` + `challenges_summary` on all seeded lab/engineering dossiers (e.g., stating simulated Docker Compose rollout conditions for `0m Release Downtime`).
- Update `ProjectResource` in Filament v3, `projects/index.blade.php` (all 4 filter pills), and `projects/show.blade.php` (Verification Conditions banner + Challenges section).
- Clarify hero metric labels on `/` (`04 Core Disciplines`, `0m Simulated Cutover`, `100% CI Trivy Gates`).

### Priority 2 — "About C28 Studios" (Founder-Led Section, CMS-Driven)
- Seed CMS-editable `SiteSetting` keys (`group = 'founder'`):
  - `founder.name` (`Boris Jacobs`)
  - `founder.role` (`Founder & Lead Software / Cloud Engineer`)
  - `founder.bio` (honest founder-led studio overview)
  - `founder.background` (web application engineering + practical Linux/Docker/CI/CD specialization)
  - `founder.photo` (`type = image`, uploadable in `/admin → Site Settings`, clean monogram fallback until uploaded)
  - `founder.github_url` (`https://github.com/iam-borisjacobs`)
  - `founder.linkedin_url` (`""` — editable in `/admin` whenever ready)
- Add a clean, scannable **"About C28 Studios"** founder section on `/` with photo/monogram, role, background, and GitHub/LinkedIn links.

### Priority 3 — Real Client Testimonials CMS (Zero Fake Quotes)
- Create migration `create_testimonials_table` (`author_name`, `author_role`, `company`, `quote`, `project_id` nullable FK, `is_verified`, `is_published`, `sort_order`), `App\Models\Testimonial`, `TestimonialFactory`, and Filament v3 `TestimonialResource` (under `Engineering Content`).
- Render the **Client Feedback** section on `/` and `/projects` **only** when `Testimonial::published()->verified()` returns rows — **zero** fake quotes seeded.

### Priority 4 — Simplified 2-Step Inquiry Form (Modal + `/contact`)
- Add migration adding nullable `repo_url` (`string(255)`) and `current_infrastructure` (`string(255)`) to `inquiries`; update `Inquiry`, `StoreInquiryRequest` (sanitized + injection-checked), `InquiryController`, and `InquiryResource`.
- Refactor both `layouts/app.blade.php` (Consultation Modal) and `pages/contact.blade.php` (`/contact`):
  - **Step 1 (Always Visible, Low Friction):** Name *, Email *, Company *(optional)*, What do you need help with? *, Brief description of the problem *.
  - **Step 2 (Collapsible Optional Section — `"+ Add technical details (optional)"`):** Repository URL, Current Infrastructure, Engagement Model, Target Budget, Timeline.

### Priority 5 — "How We Work — 6-Stage C28 Engineering Workflow"
- Add the structured 6-stage client workflow (`01 Discovery` → `02 Architecture & Planning` → `03 Implementation` → `04 Validation` → `05 Handover & Documentation` → `06 Ongoing Operations`):
  - Concise 6-stage visual band on `/` (linking into `/blueprint`).
  - Expanded 6-stage overview above the interactive 10-step Docker/Linux blueprint on `/blueprint`.

### Priority 6 — Refined Pricing Transparency & Quote Process
- Remove the hardcoded `$1,200` starting USD price from the homepage `/` CTA bar so Nigerian SMEs and international founders alike enter without premature price friction.
- On `/pricing`, add the transparent note:
  *"Engagements are scoped according to project complexity, infrastructure requirements, and business needs. Pricing may vary by client location and engagement model."*
- Add a clean 3-step **How to Get a Quote** callout on `/pricing`.

### Priority 7 — DevOps-First Visual Hierarchy & Mentorship Separation
- Redesign the Services grid on `/` and `/services` into two deliberate visual tiers:
  - **Core Specialization Row (Prominent):** `01 • DevOps & Cloud Engineering` (featured emerald-highlighted card) + `02 • DevSecOps Integration` (strong secondary highlight).
  - **Supporting Engineering Row (Subtle):** `03 • Software Development` + `04 • Website Development` (compact supporting cards that reinforce rather than compete with DevOps).
- Remove `/ Mentorship` from the core B2B top header links so the primary bar stays purely B2B (`/ Services`, `/ Blueprint`, `/ Projects`, `/ Pricing`, `/ Lab Notes`, `/ Contact`), and surface Mentorship cleanly in the footer (under a separate **Academy / Training** section), in the mobile drawer under a `Training` divider, and as a distinct slim footer callout on `/`.

---

## 3. Files Impacted

- **Migrations:** `add_credibility_fields_to_projects_table`, `create_testimonials_table`, `add_optional_context_to_inquiries_table`
- **Models & Factories:** `Project`, `Post`, `Inquiry`, `Testimonial` (+ `TestimonialFactory`)
- **Filament Resources:** `ProjectResource`, `PostResource`, `InquiryResource`, `TestimonialResource`
- **Controllers & Requests:** `HomeController`, `PageController`, `ProjectController`, `InquiryController`, `SeoController`, `StoreInquiryRequest`
- **Seeders:** `C28ContentSeeder`
- **Views & JS:** `welcome.blade.php`, `layouts/app.blade.php`, `pages/services.blade.php`, `pages/blueprint.blade.php`, `pages/pricing.blade.php`, `pages/contact.blade.php`, `projects/index.blade.php`, `projects/show.blade.php`, `resources/js/app.js`
- **Tests:** `DomainSchemaTest`, `AdminCmsResourcesTest`, `PublicFrontendTest`, `LeadCaptureInquiryTest`, `SecurityAndSeoTest`

---

## 4. Verification Plan (Stage C)

- Run `php artisan migrate:fresh --seed` locally? (No — keep local SQLite intact; run `php artisan migrate` for new migrations + `php artisan test --no-ansi` in isolated SQLite `:memory:` and `npm run build`!)
- Verify all existing + new tests pass across all suites, and regenerate an updated MySQL SQL migration/export snippet for cPanel if needed.

---

**Stage A Hard Stop:** Awaiting explicit user approval to proceed with Stage B implementation.
