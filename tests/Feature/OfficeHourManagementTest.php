<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\OfficeHour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class OfficeHourManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorized_user_can_create_office_hour(): void
    {
        $user = $this->adminUser();
        $year = AcademicYear::factory()->create();

        $response = $this->actingAs($user)->post('/office-hours', [
            'name' => 'Primary Schedule',
            'description' => 'Main school day',
            'academic_year_id' => $year->id,
            'start_time' => '08:00',
            'end_time' => '15:00',
            'status' => 'active',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('office_hours', [
            'name' => 'Primary Schedule',
            'academic_year_id' => $year->id,
            'created_by' => $user->id,
        ]);
    }

    public function test_office_hour_end_time_must_be_after_start_time(): void
    {
        $user = $this->adminUser();
        $year = AcademicYear::factory()->create();

        $response = $this->actingAs($user)->post('/office-hours', [
            'name' => 'Invalid Schedule',
            'academic_year_id' => $year->id,
            'start_time' => '15:00',
            'end_time' => '08:00',
            'status' => 'active',
        ]);

        $response->assertSessionHasErrors('end_time');
    }

    public function test_staff_without_create_permission_cannot_create_office_hour(): void
    {
        $year = AcademicYear::factory()->create();
        $user = User::factory()->create();
        $role = Role::findOrCreate('Staff');
        Permission::findOrCreate('view office hours');
        $role->syncPermissions(['view office hours']);
        $user->assignRole($role);

        $response = $this->actingAs($user)->post('/office-hours', [
            'name' => 'Blocked Schedule',
            'academic_year_id' => $year->id,
            'start_time' => '08:00',
            'end_time' => '15:00',
            'status' => 'active',
        ]);

        $response->assertForbidden();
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
