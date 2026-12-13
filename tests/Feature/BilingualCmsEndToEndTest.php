<?php

namespace Tests\Feature;

use App\Models\CodingProject;
use App\Models\Education;
use App\Models\Post;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BilingualCmsEndToEndTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'is_admin' => true,
            'username' => 'raffa-admin',
        ]);
    }

    public function test_admin_updates_to_all_cms_models_render_bilingual_en_and_id_on_public_pages(): void
    {
        $admin = $this->adminUser();

        // 1. Education (even with legacy institution 'SMKN 1 Depok', Admin edit is NOT overridden by lang files)
        $edu = Education::create([
            'institution' => 'SMKN 1 Depok',
            'degree' => 'Old Degree',
            'field_of_study' => 'Old Field',
            'start_year' => '2024',
            'end_year' => '2027',
            'description' => 'Old Desc',
        ]);

        $this->actingAs($admin)->put("/admin/educations/{$edu->id}", [
            'institution' => 'SMKN 1 Depok',
            'institution_id' => 'SMK Negeri 1 Depok',
            'degree' => 'Vocational Software Diploma',
            'degree_id' => 'Sekolah Menengah Kejuruan RPL',
            'field_of_study' => 'Backend Systems Track',
            'field_of_study_id' => 'Jalur Sistem Backend',
            'start_year' => '2024',
            'end_year' => '',
            'description' => 'Updated EN education note.',
            'description_id' => 'Catatan pendidikan ID terbaru.',
        ])->assertRedirect();

        // 2. Skill (without sending proficiency percentage!)
        $this->actingAs($admin)->post('/admin/skills', [
            'name' => 'Analytical Leadership',
            'name_id' => 'Kepemimpinan Analitis',
            'type' => 'soft',
        ])->assertRedirect();

        // 3. Coding Project (even with legacy title 'System E-vote', Admin edit takes full effect in EN & ID)
        $cp = CodingProject::create([
            'title' => 'System E-vote',
            'description' => 'Old E-vote description',
            'category' => 'web',
            'type' => 'school',
            'year' => 2026,
            'order' => 1,
        ]);

        $this->actingAs($admin)->put("/admin/coding-projects/{$cp->id}", [
            'title' => 'System E-vote',
            'title_id' => 'Sistem E-Voting Sekolah',
            'description' => 'Used by 1,200 students for OSIS election.',
            'description_id' => 'Digunakan oleh 1.200 siswa untuk pemilihan OSIS.',
            'category' => 'Web System',
            'category_id' => 'Sistem Web',
            'type' => 'school',
            'year' => 2026,
            'order' => 1,
            'architecture_diagram' => 'Client -> Laravel -> PostgreSQL',
            'architecture_diagram_id' => 'Klien -> Laravel -> PostgreSQL',
        ])->assertRedirect();

        // 4. Gallery Project
        $gp = Project::create([
            'title' => 'Event Committee - Bulan Bahasa 2025',
            'description' => 'Old gallery desc',
            'is_visible' => true,
            'order' => 1,
        ]);

        $this->actingAs($admin)->put("/admin/projects/{$gp->id}", [
            'title' => 'Event Committee - Bulan Bahasa 2025',
            'title_id' => 'Panitia Acara - Bulan Bahasa 2025',
            'description' => 'Coordinated 300+ student participants.',
            'description_id' => 'Mengoordinasikan 300+ peserta siswa.',
            'is_visible' => '1',
            'order' => 1,
        ])->assertRedirect();

        // 5. Blog Post on /guestbook
        $this->actingAs($admin)->post('/admin/posts', [
            'title' => 'Designing Reliable APIs',
            'title_id' => 'Merancang API yang Andal',
            'category' => 'Architecture',
            'category_id' => 'Arsitektur',
            'content' => '<p>English technical article body.</p>',
            'content_id' => '<p>Isi artikel teknis bahasa Indonesia.</p>',
            'is_published' => '1',
        ])->assertRedirect();

        // Verify Homepage renders ALL updated EN & ID attributes from DB without hardcoded overrides
        $this->get('/')
            ->assertOk()
            ->assertSee('data-i18n-en="SMKN 1 Depok"', false)
            ->assertSee('data-i18n-id="SMK Negeri 1 Depok"', false)
            ->assertSee('data-i18n-en="Vocational Software Diploma"', false)
            ->assertSee('data-i18n-id="Sekolah Menengah Kejuruan RPL"', false)
            ->assertSee('data-i18n-en="2024 - Present"', false)
            ->assertSee('data-i18n-id="2024 - Sekarang"', false)
            ->assertSee('data-i18n-en="Analytical Leadership"', false)
            ->assertSee('data-i18n-id="Kepemimpinan Analitis"', false)
            ->assertSee('data-i18n-en="Used by 1,200 students for OSIS election."', false)
            ->assertSee('data-i18n-id="Digunakan oleh 1.200 siswa untuk pemilihan OSIS."', false)
            ->assertSee('data-i18n-id="Sistem E-Voting Sekolah"', false)
            ->assertSee('data-i18n-en="Coordinated 300+ student participants."', false)
            ->assertSee('data-i18n-id="Mengoordinasikan 300+ peserta siswa."', false)
            ->assertDontSee('data-i18n="education.smk.degree"', false)
            ->assertDontSee('data-i18n="projects.items.evote.desc"', false);

        // Verify /guestbook Connect page renders bilingual toggle + EN & ID blog post content
        $this->get('/guestbook')
            ->assertOk()
            ->assertSee('id="connectLanguageToggle"', false)
            ->assertSee('data-i18n-en="Designing Reliable APIs"', false)
            ->assertSee('data-i18n-id="Merancang API yang Andal"', false)
            ->assertSee('English technical article body.', false)
            ->assertSee('Isi artikel teknis bahasa Indonesia.', false);
    }

    public function test_backfill_command_populates_missing_indonesian_fields_without_overwriting_admin_edits(): void
    {
        Education::create([
            'institution' => 'SMKN 1 Depok',
            'degree' => 'Vocational High School',
            'field_of_study' => 'PPLG',
            'start_year' => '2024',
            'description' => 'Custom EN',
            'description_id' => 'Custom ID from Admin',
        ]);
        Skill::create(['name' => 'Communication', 'type' => 'soft', 'proficiency' => 90]);
        CodingProject::create([
            'title' => 'System E-vote',
            'description' => 'EN E-vote',
            'category' => 'design',
            'type' => 'school',
            'order' => 0,
        ]);

        $this->artisan('portfolio:backfill-bilingual')->assertExitCode(0);

        $edu = Education::firstOrFail();
        $this->assertSame('Sekolah Menengah Kejuruan', $edu->degree_id);
        $this->assertSame('Custom ID from Admin', $edu->description_id);

        $skill = Skill::firstOrFail();
        $this->assertSame('Komunikasi', $skill->name_id);

        $cp = CodingProject::firstOrFail();
        $this->assertNotEmpty($cp->description_id);
        $this->assertSame('Desain', $cp->category_id);
    }
}
