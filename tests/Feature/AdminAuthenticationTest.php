<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_and_legacy_key_cannot_access_the_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.dashboard', ['key' => 'raffa']))
            ->assertRedirect(route('admin.login'));
    }

    public function test_an_administrator_can_log_in_with_username_and_log_out(): void
    {
        $admin = User::factory()->create([
            'name' => 'Raffa Nur Musyaffa',
            'username' => 'Raffa Nur Musyaffa',
            'email' => 'admin@example.test',
            'is_admin' => true,
        ]);

        $this->post(route('admin.login.submit'), [
            'username' => 'raffa nur musyaffa',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_an_administrator_can_still_log_in_with_email_in_username_field(): void
    {
        $admin = User::factory()->create([
            'username' => 'Raffa Admin',
            'email' => 'admin@example.test',
            'is_admin' => true,
        ]);

        $this->post(route('admin.login.submit'), [
            'username' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_non_administrators_cannot_log_in_to_the_admin_panel(): void
    {
        $user = User::factory()->create([
            'username' => 'member_user',
            'email' => 'member@example.test',
            'is_admin' => false,
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.submit'), [
                'username' => $user->username,
                'password' => 'password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_failed_login_attempts_are_throttled(): void
    {
        $payload = [
            'username' => 'missing_admin',
            'password' => 'not-the-right-password',
        ];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('admin.login'))
                ->post(route('admin.login.submit'), $payload)
                ->assertRedirect(route('admin.login'));
        }

        $this->post(route('admin.login.submit'), $payload)
            ->assertTooManyRequests();
    }

    public function test_admin_reset_command_replaces_existing_users(): void
    {
        $oldAdmin = User::factory()->create([
            'username' => 'Old Admin',
            'email' => 'old@example.test',
            'is_admin' => true,
        ]);

        $this->artisan('admin:reset', [
            '--username' => 'New Admin',
            '--email' => 'new-admin@example.test',
            '--password' => 'strong-password-1234',
        ])->assertSuccessful();

        $this->assertDatabaseMissing('users', ['id' => $oldAdmin->id]);
        $this->assertSame(1, User::count());

        $this->post(route('admin.login.submit'), [
            'username' => 'New Admin',
            'password' => 'strong-password-1234',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_sidebar_links_to_public_cdn_site_and_omits_redundant_specs_menu(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'is_admin' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee(config('public-site.public_url'));
        $response->assertDontSee('Detail Specs');
    }
}
