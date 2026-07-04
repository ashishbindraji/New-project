<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\OfficeHour;
use App\Models\OfficeHourEvent;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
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

        $roles = [
            'Super Admin' => $permissions,
            'School Admin' => $permissions,
            'Staff' => ['view office hours'],
            'Teacher' => ['view office hours'],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            Role::findOrCreate($roleName)->syncPermissions($rolePermissions);
        }

        $admin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);
        $admin->assignRole('Super Admin');

        $year = AcademicYear::create([
            'name' => '2026-2027',
            'starts_on' => '2026-04-01',
            'ends_on' => '2027-03-31',
            'is_current' => true,
        ]);

        $officeHour = OfficeHour::create([
            'name' => 'Regular School Day',
            'description' => 'Default weekday schedule for office and academic periods.',
            'academic_year_id' => $year->id,
            'start_time' => '08:00',
            'end_time' => '15:30',
            'status' => 'active',
            'created_by' => $admin->id,
        ]);

        $events = [
            ['office_open', 'Office Open', '08:00', 10, '#2E7D32'],
            ['assembly', 'Morning Assembly', '08:10', 20, '#0288D1'],
            ['period', 'Period 1', '08:30', 45, '#5E35B1'],
            ['break', 'Short Break', '09:15', 15, '#F9A825'],
            ['period', 'Period 2', '09:30', 45, '#5E35B1'],
            ['lunch_break', 'Lunch Break', '12:30', 45, '#EF6C00'],
            ['office_close', 'Office Close', '15:20', 10, '#C62828'],
        ];

        foreach ($events as $index => [$type, $title, $start, $duration, $color]) {
            $end = now()->setTimeFromTimeString($start)->addMinutes($duration)->format('H:i');

            OfficeHourEvent::create([
                'office_hour_id' => $officeHour->id,
                'event_type' => $type,
                'title' => $title,
                'start_time' => $start,
                'end_time' => $end,
                'duration' => $duration,
                'color' => $color,
                'sort_order' => $index + 1,
                'status' => 'active',
                'created_by' => $admin->id,
            ]);
        }
    }
}
