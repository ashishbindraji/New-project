<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\OfficeHour;
use App\Models\OfficeHourEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class OfficeHourEventValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_end_time_is_calculated_from_duration(): void
    {
        $user = $this->adminUser();
        $officeHour = $this->officeHour($user);

        $response = $this->actingAs($user)->post("/office-hours/{$officeHour->id}/events", $this->eventPayload([
            'start_time' => '08:10',
            'duration' => 35,
        ]));

        $response->assertRedirect();
        $this->assertDatabaseHas('office_hour_events', [
            'office_hour_id' => $officeHour->id,
            'start_time' => '08:10',
            'end_time' => '08:45',
            'duration' => 35,
        ]);
    }

    public function test_events_cannot_overlap(): void
    {
        $user = $this->adminUser();
        $officeHour = $this->officeHour($user);
        OfficeHourEvent::factory()->create([
            'office_hour_id' => $officeHour->id,
            'start_time' => '09:00',
            'end_time' => '09:45',
            'duration' => 45,
        ]);

        $response = $this->actingAs($user)->post("/office-hours/{$officeHour->id}/events", $this->eventPayload([
            'start_time' => '09:30',
            'duration' => 30,
        ]));

        $response->assertSessionHasErrors('start_time');
    }

    public function test_event_must_stay_inside_office_hour_range(): void
    {
        $user = $this->adminUser();
        $officeHour = $this->officeHour($user);

        $response = $this->actingAs($user)->post("/office-hours/{$officeHour->id}/events", $this->eventPayload([
            'start_time' => '14:45',
            'duration' => 30,
        ]));

        $response->assertSessionHasErrors('start_time');
    }

    public function test_duplicate_office_open_is_rejected(): void
    {
        $user = $this->adminUser();
        $officeHour = $this->officeHour($user);
        OfficeHourEvent::factory()->officeOpen()->create(['office_hour_id' => $officeHour->id]);

        $response = $this->actingAs($user)->post("/office-hours/{$officeHour->id}/events", $this->eventPayload([
            'event_type' => 'office_open',
            'title' => 'Office Open Again',
            'start_time' => '08:00',
            'duration' => 5,
        ]));

        $response->assertSessionHasErrors('event_type');
    }

    private function eventPayload(array $overrides = []): array
    {
        return array_merge([
            'event_type' => 'period',
            'title' => 'Period 1',
            'description' => 'Academic period',
            'start_time' => '09:00',
            'duration' => 45,
            'color' => '#1976D2',
            'status' => 'active',
        ], $overrides);
    }

    private function officeHour(User $user): OfficeHour
    {
        return OfficeHour::factory()->create([
            'academic_year_id' => AcademicYear::factory()->create()->id,
            'start_time' => '08:00',
            'end_time' => '15:00',
            'created_by' => $user->id,
        ]);
    }

    private function adminUser(): User
    {
        $permissions = [
            'view office hours',
            'create office hours',
            'update office hours',
            'delete office hours',
            'create office hour events',
            'update office hour events',
            'delete office hour events',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        $role = Role::findOrCreate('School Admin');
        $role->syncPermissions($permissions);

        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }
}
