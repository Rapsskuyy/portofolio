<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
