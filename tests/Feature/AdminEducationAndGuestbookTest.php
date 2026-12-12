<?php

namespace Tests\Feature;

use App\Models\Education;
use App\Models\GuestBook;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEducationAndGuestbookTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_educations(): void
    {
        $this->get(route('admin.educations.index'))
            ->assertRedirect(route('admin.login'));

        $this->post(route('admin.educations.store'), [
            'institution' => 'SMKN 1 Depok',
            'degree' => 'SMK',
            'field_of_study' => 'PPLG',
            'start_year' => '2024',
        ])->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_update_and_delete_an_education_record(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.educations.store'), [
                'institution' => 'SMKN 1 Depok',
                'degree' => 'Sekolah Menengah Kejuruan',
                'field_of_study' => 'PPLG',
                'start_year' => '2024/2025',
                'end_year' => '2026/2027',
                'description' => 'Software engineering focus.',
            ])
            ->assertRedirect(route('admin.educations.index'));

        $education = Education::where('institution', 'SMKN 1 Depok')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.educations.update', $education), [
                'institution' => 'SMKN 1 Depok',
                'degree' => 'Vocational High School',
                'field_of_study' => 'Software Engineering (PPLG)',
                'start_year' => '2024/2025',
                'end_year' => '2026/2027',
                'description' => 'Updated description.',
            ])
            ->assertRedirect(route('admin.educations.index'));

        $this->assertDatabaseHas('educations', [
            'id' => $education->id,
            'degree' => 'Vocational High School',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.educations.delete', $education))
            ->assertRedirect(route('admin.educations.index'));

        $this->assertDatabaseMissing('educations', ['id' => $education->id]);
    }

    public function test_admin_can_mark_guestbook_messages_as_read(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $first = GuestBook::create([
            'name' => 'Sender One',
            'email' => 'one@example.test',
            'message' => 'Hello Raffa!',
        ]);
        $second = GuestBook::create([
            'name' => 'Sender Two',
            'message' => 'Second message',
        ]);

        $this->assertNull($first->read_at);

        $this->actingAs($admin)
            ->patch(route('admin.guestbook.read', $first))
            ->assertRedirect();

        $this->assertNotNull($first->fresh()->read_at);
        $this->assertNull($second->fresh()->read_at);

        $this->actingAs($admin)
            ->patch(route('admin.guestbook.read-all'))
            ->assertRedirect();

        $this->assertNotNull($second->fresh()->read_at);
    }
}
