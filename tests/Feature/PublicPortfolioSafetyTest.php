<?php

namespace Tests\Feature;

use App\Models\CodingProject;
use App\Models\Post;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PublicPortfolioSafetyTest extends TestCase
{
    use RefreshDatabase;

    public function test_duplicate_post_titles_receive_unique_slugs(): void
    {
        $first = Post::create(['title' => 'My First Post', 'content' => 'First post content']);
        $second = Post::create(['title' => 'My First Post', 'content' => 'Second post content']);

        $this->assertSame('my-first-post', $first->slug);
        $this->assertSame('my-first-post-2', $second->slug);
    }

    public function test_post_content_removes_scripts_event_handlers_and_unsafe_links(): void
    {
        $post = new Post([
            'content' => '<p onclick="alert(1)"/onmouseover="alert(2)"><strong>Aman</strong> <a href="javascript:alert(1)">bad</a> <a href="java&#09;script:alert(3)">tab</a> <a href="https://example.com">good</a></p><script>alert(1)</script>',
        ]);

        $content = $post->safe_content;

        $this->assertStringContainsString('<strong>Aman</strong>', $content);
        $this->assertStringContainsString('href="https://example.com"', $content);
        $this->assertStringContainsString('rel="noopener noreferrer"', $content);
        $this->assertStringNotContainsString('onclick=', $content);
        $this->assertStringNotContainsString('onmouseover=', $content);
        $this->assertStringNotContainsString('javascript:', $content);
        $this->assertStringNotContainsString('alert(3)', $content);
        $this->assertStringNotContainsString('<script>', $content);
    }

    public function test_guestbook_page_contains_the_required_interactions(): void
    {
        $this->get(route('portfolio.guestbook'))
            ->assertOk()
            ->assertSee('function openBlogModal', false)
            ->assertSee('function closeBlogModal', false)
            ->assertSee('function openGuestbookModal', false)
            ->assertSee('function closeGuestbookModal', false)
            ->assertSee('id="guestbookModal"', false)
            ->assertDontSee('API Playground', false)
            ->assertDontSee('function selectEndpoint', false);
    }

    public function test_homepage_does_not_load_nonessential_scripts_during_initial_render(): void
    {
        $this->get(route('portfolio.home'))
            ->assertOk()
            ->assertSee('rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"', false)
            ->assertDontSee('bootstrap.bundle.min.js', false)
            ->assertDontSee('setInterval(() => {', false)
            ->assertDontSee('cdn.jsdelivr.net/npm/sweetalert2@11', false);
    }

    public function test_homepage_uses_the_compact_intro_and_accessible_navigation_hooks(): void
    {
        $this->get(route('portfolio.home'))
            ->assertOk()
            ->assertSee('id="portfolioSplash"', false)
            ->assertSee('class="nav-dot-label">Home</span>', false)
            ->assertSee('data-section-reveal', false)
            ->assertDontSee('Software Engineering student at SMKN 1 Depok with a dedicated focus on Backend Architecture.', false);
    }

    public function test_homepage_skills_render_clean_bilingual_list_without_percentage_bars(): void
    {
        Skill::create(['name' => 'Communication', 'name_id' => 'Komunikasi', 'type' => 'soft', 'proficiency' => 100]);
        Skill::create(['name' => 'Laravel', 'type' => 'hard', 'proficiency' => 100]);

        $this->get(route('portfolio.home'))
            ->assertOk()
            ->assertSee('skills-list--clean', false)
            ->assertSee('skill-list-item', false)
            ->assertSee('data-i18n-en="Communication"', false)
            ->assertSee('data-i18n-id="Komunikasi"', false)
            ->assertSee('data-i18n-en="Laravel"', false)
            ->assertSee('data-i18n-id="Laravel"', false)
            ->assertDontSee('skill-bar-fill', false)
            ->assertDontSee('role="progressbar"', false)
            ->assertDontSee('circle-progress', false);

        $portfolioScript = file_get_contents(public_path('js/portfolio.js'));
        $portfolioStyles = file_get_contents(public_path('css/portfolio.css'));

        $this->assertIsString($portfolioScript);
        $this->assertIsString($portfolioStyles);
        $this->assertStringNotContainsString('.skill-bar-fill', $portfolioScript);
        $this->assertStringContainsString('new IntersectionObserver', $portfolioScript);
        $this->assertStringNotContainsString('circumference', $portfolioScript);
        $this->assertStringNotContainsString('strokeDashoffset', $portfolioScript);
        $this->assertStringNotContainsString('.circle-progress', $portfolioStyles);
        $this->assertStringContainsString('.skills-list--clean', $portfolioStyles);
        $this->assertStringContainsString('@media (max-width: 768px)', $portfolioStyles);
        $this->assertStringContainsString('@media (min-width: 769px) and (max-width: 1100px)', $portfolioStyles);
        $this->assertStringContainsString('@media (min-width: 1101px) and (max-width: 1199px)', $portfolioStyles);
        $this->assertStringContainsString('overflow-wrap: anywhere', $portfolioStyles);
    }

    public function test_legacy_subpages_redirect_to_homepage_sections(): void
    {
        $this->get('/about')->assertRedirect('/#about')->assertStatus(301);
        $this->get('/skills')->assertRedirect('/#skills')->assertStatus(301);
        $this->get('/experience')->assertRedirect('/#experience')->assertStatus(301);
    }

    public function test_contact_details_come_from_a_single_profile_config_on_every_page(): void
    {
        config()->set('profile.email', 'single-source@example.test');

        $this->get(route('portfolio.home'))->assertOk()
            ->assertSee('single-source@example.test')
            ->assertDontSee('wa.me/', false)
            ->assertDontSee('tel:+', false)
            ->assertDontSee('8476', false);
        $this->get(route('portfolio.guestbook'))->assertOk()
            ->assertSee('single-source@example.test')
            ->assertDontSee('wa.me/', false)
            ->assertDontSee('tel:+', false)
            ->assertDontSee('8476', false)
            ->assertDontSee('data-lucide', false)
            ->assertDontSee('unpkg.com/lucide', false);
    }

    public function test_public_write_routes_are_rate_limited(): void
    {
        $this->assertContains('throttle:public-submissions', Route::getRoutes()->getByName('public-api.testimonials.store')->gatherMiddleware());
        $this->assertContains('throttle:public-submissions', Route::getRoutes()->getByName('public-api.guestbook.store')->gatherMiddleware());
        $this->assertNull(Route::getRoutes()->getByName('testimonial.store'));
        $this->assertNull(Route::getRoutes()->getByName('guestbook.store'));
        $this->get('/api/v1/ping')->assertNotFound();
        $this->get('/admin/mock-apis')->assertNotFound();
    }

    public function test_public_pages_include_security_headers_seo_metadata_and_sitemap(): void
    {
        $home = $this->get(route('portfolio.home'));
        $home->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertSee('property="og:title"', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('application/ld+json', false);

        $this->get(route('portfolio.sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false)
            ->assertSee('/guestbook</loc>', false);
    }

    public function test_coding_project_upload_uses_supabase_when_configured(): void
    {
        Storage::fake('supabase');
        config()->set('filesystems.default', 'supabase');
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(route('admin.coding_projects.store'), [
            'title' => 'Supabase Coding Project',
            'description' => 'Storage test project',
            'image_file' => UploadedFile::fake()->image('coding.png'),
            'category' => 'web',
            'type' => 'personal',
            'order' => 0,
        ]);

        $response->assertSessionHasNoErrors();
        $project = CodingProject::where('title', 'Supabase Coding Project')->firstOrFail();
        $this->assertNotEmpty(Storage::disk('supabase')->allFiles('coding-projects'));
        $this->assertStringContainsString('coding-projects/', $project->image_url);
    }

    public function test_coding_project_rejects_unsafe_urls(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->from(route('admin.coding_projects.index'))
            ->post(route('admin.coding_projects.store'), [
                'title' => 'Unsafe URL Project',
                'description' => 'Validation test project',
                'demo_url' => 'javascript:alert(1)',
                'category' => 'web',
                'type' => 'personal',
                'order' => 0,
            ])
            ->assertRedirect(route('admin.coding_projects.index'))
            ->assertSessionHasErrors('demo_url');
    }
}
