<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\PricingTier;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicFrontendTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_concise_summary_and_links_to_dedicated_pages(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);

        // 4-Tier Service Hierarchy Summary
        $response->assertSee('DevOps & Cloud Engineering');
        $response->assertSee('DevSecOps Integration');
        $response->assertSee('Software Development');
        $response->assertSee('Website Development');
        $response->assertSee('01 • Primary Service');
        $response->assertSee('02 • Secondary Service');
        $response->assertSee('03 • Supporting Service');
        $response->assertSee('04 • Supporting Service');

        // Featured Projects Snapshot + Transparent 4-Type Classification
        $response->assertSee('End-to-End Docker, Nginx TLS 1.3 & GitHub Actions Production Pipeline');
        $response->assertSee('Engineering Project');
        $response->assertSee('Lab Demonstration');

        // Founder-Led About C28 & 6-Stage How We Work Workflow
        $response->assertSee('About C28 Studios');
        $response->assertSee('Boris Jacobs');
        $response->assertSee('The 6-Stage C28 Engineering Workflow');
        $response->assertSee('Discovery');
        $response->assertSee('Handover & Documentation');

        // Zero Fabrication: Testimonials section stays hidden until verified quotes exist
        $response->assertDontSee('id="testimonials"', false);

        // No premature USD starting price friction on homepage
        $response->assertDontSee('$1,200');

        // Links to dedicated pages
        $response->assertSee(route('services.index'));
        $response->assertSee(route('blueprint.index'));
        $response->assertSee(route('projects.index'));
        $response->assertSee(route('pricing.index'));
        $response->assertSee(route('posts.index'));
        $response->assertSee(route('mentorship'));
        $response->assertSee(route('contact'));

        // Decluttered homepage no longer embeds the full control plane console, pricing grids, or FAQ accordion
        $response->assertDontSee('id="consoleTerminalLogs"', false);
        $response->assertDontSee('id="pricingGridSprint"', false);
        $response->assertDontSee('id="bpStepNumber"', false);

        // Publishing a verified real client testimonial renders the Client Feedback section
        Testimonial::factory()->create([
            'author_name' => 'Amina Adeyemi',
            'company' => 'Thrive Infrastructure Limited',
            'quote' => 'C28 delivered our corporate web platform cleanly and on schedule.',
            'is_verified' => true,
            'is_published' => true,
        ]);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('id="testimonials"', false)
            ->assertSee('Amina Adeyemi')
            ->assertSee('Thrive Infrastructure Limited');
    }

    public function test_dedicated_pages_render_full_cms_sections_and_live_database_updates(): void
    {
        $this->seed(DatabaseSeeder::class);

        // 1. /services — DevOps-first 4-tier breakdown, interactive control plane, code artifacts & scenarios
        $servicesResp = $this->get(route('services.index'));
        $servicesResp->assertStatus(200);
        $servicesResp->assertSee('How Our Connected Engineering Studio Works');
        $servicesResp->assertSee('id="consoleTerminalLogs"', false);
        $servicesResp->assertSee('id="codeBlockContent"', false);
        $servicesResp->assertSee('Real Engineering Problems We Solve For Teams');

        // 2. /blueprint — 6-stage workflow + 10-step delivery sequence
        $blueprintResp = $this->get(route('blueprint.index'));
        $blueprintResp->assertStatus(200);
        $blueprintResp->assertSee('The 6-Stage C28 Engineering Workflow');
        $blueprintResp->assertSee('From Local Application To Hardened Production');
        $blueprintResp->assertSee('id="bpStepNumber"', false);

        // 3. /projects — full projects & lab archive with 4-type labels + verification context
        $projectsResp = $this->get(route('projects.index'));
        $projectsResp->assertStatus(200);
        $projectsResp->assertSee('End-to-End Docker, Nginx TLS 1.3 & GitHub Actions Production Pipeline');
        $projectsResp->assertSee('Automated DevSecOps Container Vulnerability & Secret Isolation Gate');
        $projectsResp->assertSee('Full-Stack Web Platform & Hardened Cloud Control Plane');
        $projectsResp->assertSee('Client Case Study');
        $projectsResp->assertSee('Engineering Project');
        $projectsResp->assertSee('Lab Demonstration');
        $projectsResp->assertSee('Technical Research');
        $projectsResp->assertSee('Simulated Lab Environment');

        // 4. /pricing — sprint + retainer pricing tiers, regional scoping note & FAQs
        $pricingResp = $this->get(route('pricing.index'));
        $pricingResp->assertStatus(200);
        $pricingResp->assertSee('Deployment & Server Setup');
        $pricingResp->assertSee('DevOps & DevSecOps Pipeline');
        $pricingResp->assertSee('Software + Cloud Engineering');
        $pricingResp->assertSee('Pricing may vary by client location and engagement model.');
        $pricingResp->assertSee('$1,200');
        $pricingResp->assertSee('$2,500');
        $pricingResp->assertSee('$4,200+');
        $pricingResp->assertSee('$750');
        $pricingResp->assertSee('$1,600');
        $pricingResp->assertSee('$3,200');
        $pricingResp->assertSee('How do Software Development, DevOps, and DevSecOps fit together at C28?');

        // 5. /insights — engineering walkthroughs archive with 5 category filters
        $postsResp = $this->get(route('posts.index'));
        $postsResp->assertStatus(200);
        $postsResp->assertSee('Practical DevOps Demonstrations');
        $postsResp->assertSee('DevSecOps & Security');
        $postsResp->assertSee('Moving a Web Application from Localhost to Production with Docker & Nginx');

        // 6. /contact — simplified 2-step intake form with optional technical drawer
        $contactResp = $this->get(route('contact'));
        $contactResp->assertStatus(200);
        $contactResp->assertSee('Scope Your Engineering Sprint Or Cloud Pipeline');
        $contactResp->assertSee('id="inquiry_name"', false);
        $contactResp->assertSee('id="contactOptionalFields"', false);

        // Live database updates propagate immediately to both homepage and dedicated pages
        $tier = PricingTier::query()->where('slug', 'sprint-devops-devsecops-pipeline')->firstOrFail();
        $tier->update([
            'price_label' => '$9,950',
            'name' => 'Enterprise DevSecOps & HA Overhaul',
        ]);

        $service = Service::query()->where('slug', 'devops-cloud-engineering')->firstOrFail();
        $service->update([
            'short_outcome' => 'Live CMS Updated Outcome: Automated zero-downtime Docker & CI/CD pipelines.',
        ]);

        SiteSetting::setValue(
            'hero.subheadline',
            'Live CMS Updated Subheadline: End-to-end software and cloud engineering from commit to production.',
            'hero'
        );

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Live CMS Updated Outcome: Automated zero-downtime Docker & CI/CD pipelines.')
            ->assertSee('Live CMS Updated Subheadline: End-to-end software and cloud engineering from commit to production.');

        $this->get(route('pricing.index'))
            ->assertStatus(200)
            ->assertSee('$9,950')
            ->assertSee('Enterprise DevSecOps & HA Overhaul');
    }

    public function test_homepage_renders_architectural_hero_with_dual_theme_video_and_playback_controls(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('id="heroCubeStage"', false);
        $response->assertSee('id="heroCubeVideoDark"', false);
        $response->assertSee('id="heroCubeVideoLight"', false);
        $response->assertSee('media/hero-cubes-dark.webm');
        $response->assertSee('media/hero-cubes-dark.mp4');
        $response->assertSee('media/hero-cubes-dark-poster.webp');
        $response->assertSee('media/hero-cubes-light.webm');
        $response->assertSee('media/hero-cubes-light.mp4');
        $response->assertSee('media/hero-cubes-light-poster.webp');
        $response->assertSee('id="heroCubePlaybackToggle"', false);
        $response->assertSee('id="heroTelemetryMeter"', false);
        $response->assertDontSee('heroEzgifCanvas');
        $response->assertSee('ALL SYSTEMS OPERATIONAL');
        $response->assertSee('Explore Services');
        $response->assertSee('Core Disciplines');
        $response->assertSee('Simulated Cutover');
        $response->assertSee('CI Trivy Gates');
    }

    public function test_homepage_supports_dynamic_site_name_top_and_bottom_logos_theme_setting_and_back_to_top_button(): void
    {
        $this->seed(DatabaseSeeder::class);

        SiteSetting::setValue('brand.name', 'Apex Cloud Studio', 'brand', SiteSetting::TYPE_TEXT);
        SiteSetting::setValue('brand.logo_top', 'branding/top-logo.png', 'brand', SiteSetting::TYPE_IMAGE);
        SiteSetting::setValue('brand.logo_bottom', 'branding/bottom-logo.png', 'brand', SiteSetting::TYPE_IMAGE);
        SiteSetting::setValue('theme.mode', 'light', 'brand', SiteSetting::TYPE_TEXT);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Apex Cloud Studio');
        $response->assertSee('storage/branding/top-logo.png');
        $response->assertSee('storage/branding/bottom-logo.png');
        $response->assertSee('data-default-theme="light"', false);
        $response->assertSee('theme-light');
        $response->assertSee('id="c28ThemeToggle"', false);
        $response->assertSee('id="c28BackToTop"', false);
    }

    public function test_project_detail_page_renders_published_project_and_builder_blocks(): void
    {
        $this->seed(DatabaseSeeder::class);

        $project = Project::query()->where('is_published', true)->firstOrFail();

        $project->update([
            'builder_blocks' => [
                [
                    'type' => 'hero_terminal',
                    'data' => [
                        'title' => 'c28-prod-cluster — deploy-verify.sh',
                        'command' => './scripts/verify-zero-downtime.sh --env=production',
                        'output' => 'STATUS: UPSTREAM HEALTHY (200 OK)',
                        'status_badge' => 'VERIFIED',
                    ],
                ],
                [
                    'type' => 'metric_callout_grid',
                    'data' => [
                        'metrics' => [
                            [
                                'value' => '0s',
                                'label' => 'Release Downtime',
                                'context' => 'Measured across 50 consecutive production deploys',
                            ],
                        ],
                    ],
                ],
                [
                    'type' => 'cta_banner',
                    'data' => [
                        'heading' => 'Need this exact deployment architecture for your team?',
                        'subtext' => 'Book a technical architecture review with C28.',
                        'button_label' => 'Request Architecture Review',
                        'button_url' => '/#consultation',
                    ],
                ],
            ],
        ]);

        $response = $this->get(route('projects.show', $project));

        $response->assertStatus(200);
        $response->assertSee($project->title);
        $response->assertSee($project->workTypeLabel());
        $response->assertSee('c28-prod-cluster — deploy-verify.sh');
        $response->assertSee('./scripts/verify-zero-downtime.sh --env=production');
        $response->assertSee('Release Downtime');
        $response->assertSee('Need this exact deployment architecture for your team?');
    }

    public function test_project_detail_page_returns_404_for_unpublished_project(): void
    {
        $project = Project::factory()->create([
            'slug' => 'draft-internal-infrastructure-audit',
            'is_published' => false,
        ]);

        $response = $this->get('/projects/' . $project->slug);

        $response->assertStatus(404);
    }

    public function test_post_detail_page_renders_published_post_and_content_blocks(): void
    {
        $this->seed(DatabaseSeeder::class);

        $post = Post::query()->where('is_published', true)->firstOrFail();

        $post->update([
            'content_blocks' => [
                [
                    'type' => 'markdown_prose',
                    'data' => [
                        'section_heading' => 'Automated Rollback Verification Protocol',
                        'body' => "Every release executes an isolated container health probe before switching Nginx upstream traffic.\n\nIf the probe fails, the previous image digest remains active.",
                    ],
                ],
                [
                    'type' => 'code_artifact_viewer',
                    'data' => [
                        'filename' => 'scripts/health-gate.sh',
                        'language' => 'bash',
                        'description' => 'Pre-cutover HTTP health verification script',
                        'code' => "curl --fail --silent http://127.0.0.1:8081/up || exit 1",
                    ],
                ],
                [
                    'type' => 'problem_solution_split',
                    'data' => [
                        'problem_title' => 'Unchecked Container Cutovers',
                        'problem' => 'Switching traffic before PHP-FPM workers initialize causes 502 Bad Gateway spikes.',
                        'solution_title' => 'Deterministic Readiness Probes',
                        'solution' => 'Verify /up inside the new container network namespace prior to reloading Nginx.',
                    ],
                ],
            ],
        ]);

        $response = $this->get(route('posts.show', $post));

        $response->assertStatus(200);
        $response->assertSee($post->title);
        $response->assertSee($post->categoryLabel());
        $response->assertSee($post->workTypeLabel());
        $response->assertSee('Automated Rollback Verification Protocol');
        $response->assertSee('scripts/health-gate.sh');
        $response->assertSee('Unchecked Container Cutovers');
        $response->assertSee('Deterministic Readiness Probes');
    }

    public function test_post_detail_page_returns_404_for_unpublished_post(): void
    {
        $post = Post::factory()->create([
            'slug' => 'unpublished-draft-walkthrough',
            'is_published' => false,
            'published_at' => null,
        ]);

        $response = $this->get('/insights/' . $post->slug);

        $response->assertStatus(404);
    }

    public function test_mentorship_page_renders_three_paths_full_16_week_curriculum_and_accepts_enrollment_inquiry(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('mentorship'));

        $response->assertStatus(200);
        $response->assertSee('Practical Web Development Mentorship');
        $response->assertSee('Learn to build software. Leverage AI. Deploy with confidence.');
        $response->assertSee('Google Antigravity');
        $response->assertSee('Starter');
        $response->assertSee('₦150,000');
        $response->assertSee('Professional');
        $response->assertSee('₦250,000');
        $response->assertSee('Premium');
        $response->assertSee('₦450,000');

        // Verify all 16 weeks exist in semantic HTML for tabs + SEO indexing
        for ($w = 1; $w <= 16; $w++) {
            $response->assertSee("WEEK {$w}");
        }

        $response->assertSee('How mentorship is delivered');
        $response->assertSee('What students need');
        $response->assertSee('Programme notes');
        $response->assertSee('"@type":"Course"', false);
        $response->assertSee('id="mentorshipForm"', false);

        // Verify /mentorship appears in sitemap.xml and llms.txt
        $this->get('/sitemap.xml')->assertStatus(200)->assertSee('/mentorship');
        $this->get('/llms.txt')->assertStatus(200)->assertSee('Practical Web Development Mentorship');

        // Verify mentorship enrollment submits cleanly through existing POST /inquiries pipeline
        $inquiryResponse = $this->postJson(route('inquiries.store'), [
            'name' => 'Jordan Okafor',
            'email' => 'jordan@example.com',
            'company' => 'Career switcher',
            'service_interest' => 'Mentorship — Premium',
            'engagement_mode' => 'sprint_fixed',
            'project_type' => 'Practical Web Development Mentorship',
            'budget_range' => '₦450,000 (16 weeks)',
            'timeline' => 'Next Available Cohort (1–2 Weeks)',
            'message' => 'Excited to join the 16-week Full-Stack & DevOps mentorship. Evenings work best.',
            'website_url' => '',
        ]);

        $inquiryResponse->assertStatus(201)->assertJson(['status' => 'logged']);
        $this->assertDatabaseHas('inquiries', [
            'email' => 'jordan@example.com',
            'service_interest' => 'Mentorship — Premium',
            'budget_range' => '₦450,000 (16 weeks)',
        ]);
    }

    public function test_homepage_header_footer_and_contact_render_custom_founder_links_social_icons_and_block_unsafe_urls(): void
    {
        $this->seed(DatabaseSeeder::class);

        SiteSetting::setValue('founder.links', [
            [
                'label' => 'Watch on YouTube',
                'icon' => 'youtube',
                'url' => 'https://youtube.com/@c28studios',
            ],
            [
                'label' => 'Book Discovery Call',
                'icon' => 'calendar',
                'url' => 'https://cal.com/boris-c28',
            ],
            [
                'label' => 'Unsafe Founder Link',
                'icon' => 'link',
                'url' => 'javascript:alert(1)',
            ],
        ], 'founder', SiteSetting::TYPE_JSON);

        SiteSetting::setValue('social.links', [
            [
                'label' => 'C28 on X',
                'icon' => 'x',
                'url' => 'https://x.com/c28studios',
                'show_in_header' => true,
            ],
            [
                'label' => 'C28 Discord',
                'icon' => 'discord',
                'url' => 'https://discord.gg/c28studios',
                'show_in_header' => false,
            ],
            [
                'label' => 'Unsafe Social Scheme',
                'icon' => 'globe',
                'url' => 'data:text/html,<script>alert(1)</script>',
                'show_in_header' => true,
            ],
        ], 'social', SiteSetting::TYPE_JSON);

        $response = $this->get('/');
        $response->assertStatus(200);

        // Custom-named Founder links with icons
        $response->assertSee('Watch on YouTube');
        $response->assertSee('https://youtube.com/@c28studios');
        $response->assertSee('Book Discovery Call');
        $response->assertSee('https://cal.com/boris-c28');

        // Header & Footer social media links
        $response->assertSee('id="c28HeaderSocialLinks"', false);
        $response->assertSee('id="c28FooterSocialLinks"', false);
        $response->assertSee('aria-label="C28 on X"', false);
        $response->assertSee('https://x.com/c28studios');
        $response->assertSee('C28 Discord');

        // Verify show_in_header=false is excluded from the header container while remaining in footer
        $html = $response->getContent();
        $headerStart = strpos($html, 'id="c28HeaderSocialLinks"');
        $themeTogglePos = strpos($html, 'id="c28ThemeToggle"');
        $this->assertNotFalse($headerStart);
        $this->assertNotFalse($themeTogglePos);
        $headerChunk = substr($html, $headerStart, $themeTogglePos - $headerStart);
        $this->assertStringContainsString('C28 on X', $headerChunk);
        $this->assertStringNotContainsString('C28 Discord', $headerChunk);

        // Unsafe URL schemes must be stripped completely
        $response->assertDontSee('Unsafe Founder Link');
        $response->assertDontSee('javascript:alert(1)');
        $response->assertDontSee('Unsafe Social Scheme');
        $response->assertDontSee('data:text/html');

        // /contact displays studio social channels cleanly
        $this->get(route('contact'))
            ->assertStatus(200)
            ->assertSee('C28 on X')
            ->assertSee('C28 Discord')
            ->assertDontSee('Unsafe Social Scheme');
    }
}
