<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAchievementTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'is_admin' => true,
            'username' => 'admin-test',
        ]);
    }

    public function test_admin_can_crud_achievements_and_public_homepage_renders_visible_items(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->post('/admin/achievements', [
                'title' => 'Internship Completion Certificate',
                'title_id' => 'Sertifikat Selesai Magang',
                'issuer' => 'PT INDI Technology',
                'category' => 'internship',
                'issued_date' => '2025',
                'description' => 'Completed Full Stack Developer internship.',
                'description_id' => 'Menyelesaikan magang Full Stack Developer.',
                'credential_url' => 'https://drive.google.com/file/d/example/view',
                'order' => 1,
                'is_visible' => '1',
            ])
            ->assertRedirect();

        $achievement = Achievement::firstOrFail();
        $this->assertSame('PT INDI Technology', $achievement->issuer);
        $this->assertTrue($achievement->is_visible);

        $this->get('/')
            ->assertOk()
            ->assertSee('Internship Completion Certificate')
            ->assertSee('PT INDI Technology')
            ->assertSee('https://drive.google.com/file/d/example/view');

        $this->actingAs($admin)
            ->put('/admin/achievements/'.$achievement->id, [
                'title' => 'School Recommendation Letter',
                'issuer' => 'SMKN 1 Depok',
                'category' => 'recommendation',
                'issued_date' => '2026',
                'order' => 2,
            ])
            ->assertRedirect();

        $achievement->refresh();
        $this->assertSame('recommendation', $achievement->category);
        $this->assertFalse($achievement->is_visible);

        $this->actingAs($admin)
            ->delete('/admin/achievements/'.$achievement->id)
            ->assertRedirect();

        $this->assertDatabaseCount('achievements', 0);
    }

    public function test_achievement_modals_support_multipart_file_upload(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->get('/admin/achievements')
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="credential_file"', false)
            ->assertSee('id="addAchFile"', false)
            ->assertSee('id="editAchFile"', false);
    }

    public function test_admin_can_upload_pdf_and_replace_and_delete_achievement_document(): void
    {
        Storage::fake('supabase');
        config()->set('filesystems.default', 'supabase');
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->post('/admin/achievements', [
                'title' => 'OSBN Gold Medal',
                'issuer' => 'OSBN',
                'category' => 'olympiad',
                'issued_date' => '2026',
                'credential_file' => UploadedFile::fake()->create('osbn.pdf', 120, 'application/pdf'),
                'order' => 1,
                'is_visible' => '1',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $achievement = Achievement::firstOrFail();
        $firstFiles = Storage::disk('supabase')->allFiles('achievements');
        $this->assertCount(1, $firstFiles);
        $this->assertStringContainsString('achievements/', (string) $achievement->credential_url);
        $this->assertStringEndsWith('.pdf', $firstFiles[0]);

        $this->actingAs($admin)
            ->put('/admin/achievements/'.$achievement->id, [
                'title' => 'OSBN Gold Medal Updated',
                'issuer' => 'OSBN',
                'category' => 'olympiad',
                'issued_date' => '2026',
                'credential_file' => UploadedFile::fake()->image('osbn-cert.png'),
                'order' => 1,
                'is_visible' => '1',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $achievement->refresh();
        $updatedFiles = Storage::disk('supabase')->allFiles('achievements');
        $this->assertCount(1, $updatedFiles);
        $this->assertNotSame($firstFiles[0], $updatedFiles[0]);

        $this->actingAs($admin)
            ->delete('/admin/achievements/'.$achievement->id)
            ->assertRedirect();

        $this->assertDatabaseCount('achievements', 0);
        $this->assertEmpty(Storage::disk('supabase')->allFiles('achievements'));
    }

    public function test_admin_rejects_unsupported_achievement_file_type(): void
    {
        Storage::fake('supabase');
        config()->set('filesystems.default', 'supabase');
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->from('/admin/achievements')
            ->post('/admin/achievements', [
                'title' => 'Unsafe Upload',
                'issuer' => 'Test',
                'category' => 'certification',
                'credential_file' => UploadedFile::fake()->create('script.php', 10, 'text/x-php'),
            ])
            ->assertRedirect('/admin/achievements')
            ->assertSessionHasErrors('credential_file');

        $this->assertDatabaseCount('achievements', 0);
        $this->assertEmpty(Storage::disk('supabase')->allFiles('achievements'));
    }
}
