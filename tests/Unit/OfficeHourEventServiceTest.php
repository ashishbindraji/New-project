<?php

namespace Tests\Unit;

use App\Models\AcademicYear;
use App\Models\OfficeHour;
use App\Models\OfficeHourEvent;
use App\Models\User;
use App\Services\OfficeHourEventService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class OfficeHourEventServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_office_close_must_be_last_by_time_range(): void
    {
        $user = $this->adminUser();
        $officeHour = OfficeHour::factory()->create([
            'academic_year_id' => AcademicYear::factory()->create()->id,
            'start_time' => '08:00',
            'end_time' => '15:00',
        ]);

        $this->expectException(ValidationException::class);

        app(OfficeHourEventService::class)->create($officeHour, [
            'event_type' => OfficeHourEvent::TYPE_OFFICE_CLOSE,
            'title' => 'Office Close',
            'start_time' => '14:00',
            'duration' => 30,
            'color' => '#C62828',
            'status' => 'active',
        ], $user);
    }

    private function adminUser(): User
    {
        foreach (['view office hours', 'create office hour events', 'update office hour events'] as $permission) {
            Permission::findOrCreate($permission);
        }

        $role = Role::findOrCreate('School Admin');
        $role->syncPermissions(['view office hours', 'create office hour events', 'update office hour events']);

        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }
}
