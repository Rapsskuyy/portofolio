<?php

namespace Tests\Feature;

use Database\Seeders\YtbPortfolioOverhaulSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class YtbOverhaulComplianceTest extends TestCase
{
    use RefreshDatabase;

    private function seedOverhaul(): void
    {
        $this->seed(YtbPortfolioOverhaulSeeder::class);
    }

    public function test_overhaul_seeder_is_idempotent(): void
    {
        $this->seedOverhaul();
        $this->seedOverhaul();

        $this->assertDatabaseCount('educations', 3);
        $this->assertDatabaseCount('coding_projects', 2);
        $this->assertDatabaseCount('project_details', 2);
        $this->assertDatabaseCount('achievements', 5);
        $this->assertDatabaseCount('skills', 25);
    }

    public function test_homepage_meets_prd_factual_sync_and_guardrails(): void
    {
        $this->seedOverhaul();

        $response = $this->get('/');
        $response->assertOk();
        $html = $response->getContent();

        // FR-01: Zero outdated grade or contradictory labels.
        $this->assertStringNotContainsString('11th-grade', $html);
        $this->assertStringNotContainsString('Typescript', $html);
        $this->assertStringNotContainsString('TypeScript', $html);
        $this->assertStringNotContainsString('Vice President II', $html);
        $this->assertStringNotContainsString('Political &amp; Civic', $html);
        $this->assertStringNotContainsString('Political & Civic', $html);
        $this->assertStringNotContainsString('TÖMER', $html);
        $this->assertStringNotContainsString('—', $html);

        // FR-01: Current grade and Türkiye study goal.
        $response->assertSee('12th-grade student at SMKN 1 Depok', false);
        $response->assertSee('Raffa Nur <br>Musyaffa', false);
        $response->assertSee('Computer Engineering in Türkiye', false);
        $response->assertSee('METU, İTÜ, Boğaziçi University', false);
        $this->assertStringNotContainsString('desktop-topbar', $html);
        $this->assertStringNotContainsString('scholarship-snapshot', $html);
        $this->assertStringNotContainsString('footer-availability', $html);
        $response->assertSee('hero-core-tools', false);
        foreach (['php.svg', 'javascript.svg', 'inertia.svg', 'react.svg', 'mysql.svg', 'bootstrap.svg', 'git.svg'] as $icon) {
            $response->assertSee("images/tech/{$icon}", false);
        }
        $this->assertStringNotContainsString('TeamViewer', $html);
        $this->assertStringNotContainsString('NetBeans', $html);
        $this->assertStringNotContainsString('Eclipse IDE', $html);

        // FR-02: Sequential section order in DOM (01 -> 07).
        $sectionOrder = [
            'id="about"',
            'id="education"',
            'id="skills"',
            'id="experience"',
            'id="projects"',
            'id="achievements"',
            'id="gallery"',
        ];
        $lastPos = -1;
        foreach ($sectionOrder as $marker) {
            $pos = strpos($html, $marker);
            $this->assertNotFalse($pos, "Missing section marker: {$marker}");
            $this->assertGreaterThan($lastPos, $pos, "Section out of order: {$marker}");
            $lastPos = $pos;
        }

        // FR-02: Education proof.
        $this->assertStringNotContainsString('88-91', $html);
        $response->assertSee('88.10/100', false);
        $response->assertSee('Rank #1 in class (Grade 11)', false);
        $response->assertSee('2027 (Expected)', false);

        // FR-04: Flagship E-Voting case study & correct stack.
        $response->assertSee('SMKN 1 Depok E-Voting System', false);
        $response->assertSee('Laravel', false);
        $response->assertSee('Inertia.js', false);
        $response->assertSee('React', false);
        $response->assertSee('JavaScript', false);
        $response->assertSee('MySQL', false);
        $response->assertSee('1,000-1,500', false);
        $response->assertSee('2 MPK + 3 OSIS', false);
        $response->assertSee('older Android/Chrome', false);
        $response->assertSee('Private School Repository', false);

        // FR-05: PT INDI Technology internship year, duration, and 4 deliverables (PRD v2 TASK-05).
        $response->assertSee('Jul 2026 - Oct 2026', false);
        $response->assertSee('4 Months', false);
        $response->assertSee('experience-deliverables', false);
        $response->assertSee('PT Bolesca Food', false);
        $response->assertSee('ADARO ALAMTRI', false);
        $response->assertSee('digital marketing dashboard', false);

        // FR-06: Website BKK SMKN 1 Depok marked In Development (PRD v2 TASK-04).
        $response->assertSee('Website BKK SMKN 1 Depok', false);
        $response->assertSee('In Development (Target: 2027)', false);
        $response->assertSee('Private Team Repository', false);

        // FR-07: Achievements & Certifications visible (OPSM 2026 Absolute Winner + OSBN + TOEIC).
        $response->assertSee('Achievements &amp; Certifications', false);
        $response->assertSee('Absolute Winner &amp; Gold Medalist - Informatics (OPSM 2026)', false);
        $response->assertSee('Absolute Winner &amp; Gold Medalist - Mathematics (OPSM 2026)', false);
        $response->assertSee('First Place, West Java Province', false);
        $response->assertSee('opsm-2026-informatics-redacted.webp', false);
        $response->assertSee('opsm-2026-mathematics-redacted.webp', false);
        $this->assertStringNotContainsString('5867/NP/OPSM', $html);
        $this->assertStringNotContainsString('4894/NP/OPSM', $html);
        $response->assertSee('2x OPSM 2026 Absolute Winner (West Java)', false);
        $response->assertSee('CV-Raffa-Nur-Musyaffa.pdf', false);
        $this->assertStringNotContainsString('Harvard', $html);
        $response->assertSee('Gold Medalist - Informatics Olympiad', false);
        $response->assertSee('Olimpiade Siswa Berprestasi Nasional (OSBN)', false);
        $response->assertSee('TOEIC Listening &amp; Reading Certificate (485/990)', false);
        $response->assertSee('485/990', false);
        $response->assertSee('toeic-2026-redacted.webp', false);

        // FR-08: Standardized leadership titles.
        $response->assertSee('Head of Political Affairs', false);
        $response->assertSee('Vice President', false);
        $response->assertSee('Member, Commission B', false);

        // FR-10: Grouped skills (full 25 verified track-record stack) and Languages row (verified TOEIC 485/990).
        $response->assertSee('Programming &amp; Markup', false);
        $response->assertSee('Frameworks &amp; Libraries', false);
        $response->assertSee('Databases &amp; Hosting', false);
        $response->assertSee('Workflow &amp; Tools', false);
        $response->assertSee('Creative &amp; Secondary Tools', false);
        $response->assertSee('Kotlin', false);
        $response->assertSee('Tailwind CSS', false);
        $response->assertSee('Android Studio', false);
        $response->assertSee('Vite', false);
        $response->assertSee('TOEIC 485/990', false);
        $response->assertSee('Basic / A2', false);
        $response->assertSee('Listening 335', false);
        $response->assertSee('lang-rows', false);
        $response->assertSee('2024-2026 (2 Terms)', false);
        $response->assertSee('2022-2024 (2 Terms)', false);
        $response->assertSee('masonry-grid', false);
        $response->assertSee('Native', false);

        // FR-11 & FR-14: Interactive modal and gallery hooks.
        $response->assertSee('data-project-detail-trigger=', false);
        $response->assertSee('id="projectQuickModal"', false);
    }

    public function test_guestbook_hides_empty_blog_and_testimonial_placeholders(): void
    {
        $response = $this->get('/guestbook');
        $response->assertOk();
        $html = $response->getContent();
        $visibleHtml = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $html) ?? $html;

        $this->assertStringNotContainsString('id="blog"', $visibleHtml);
        $this->assertStringNotContainsString('id="testimonials"', $visibleHtml);
        $this->assertStringNotContainsString('No articles published yet', $visibleHtml);
        $this->assertStringNotContainsString('No testimonials yet', $visibleHtml);
        $this->assertStringNotContainsString('—', $visibleHtml);
        $response->assertSee('id="guestbookModal"', false);
        $response->assertSee('CV-Raffa-Nur-Musyaffa.pdf', false);
        $response->assertSee('Send a Private Message', false);
    }

    public function test_bilingual_ssr_routes_hreflang_sitemap_og_and_security_headers(): void
    {
        $this->seedOverhaul();

        $en = $this->get('/en');
        $en->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('hreflang="en" href="https://www.raffanm17.my.id/en"', false)
            ->assertSee('hreflang="id" href="https://www.raffanm17.my.id/id"', false)
            ->assertSee('hreflang="x-default" href="https://www.raffanm17.my.id/"', false)
            ->assertSee('name="theme-color" content="#0f172a"', false)
            ->assertSee('name="robots" content="index, follow"', false)
            ->assertSee('og-banner.png', false)
            ->assertHeaderMissing('X-Powered-By');

        $id = $this->get('/id');
        $id->assertOk()
            ->assertSee('<html lang="id">', false)
            ->assertSee('Portofolio &amp; Berkas Beasiswa', false)
            ->assertSee('property="og:locale" content="id_ID"', false);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('/en</loc>', false)
            ->assertSee('/id</loc>', false);
    }

    public function test_legacy_evote_row_is_normalized_with_bkk_and_toeic_fallbacks(): void
    {
        \App\Models\CodingProject::create([
            'title' => 'System E-vote',
            'description' => 'Old short description.',
            'technologies' => ['Laravel', 'Inertia', 'React', 'Typescript'],
            'category' => 'web',
            'type' => 'school',
            'year' => 2026,
            'order' => 0,
        ]);

        $response = $this->get('/');
        $response->assertOk();
        $html = $response->getContent();

        $this->assertStringNotContainsString('Typescript', $html);
        $this->assertStringNotContainsString('88-91', $html);
        $response->assertSee('System E-vote', false);
        $response->assertSee('Individual Project (Mentor-Guided)', false);
        $response->assertSee('Excel report export', false);
        $response->assertSee('Private School Repository', false);
        $response->assertSee('Website BKK SMKN 1 Depok', false);
        $response->assertSee('In Development (Target: 2027)', false);
        $response->assertSee('TOEIC Certificate (Score: 485, Jul 2026)', false);
        $response->assertSee('toeic-2026-redacted.webp', false);
    }
}
