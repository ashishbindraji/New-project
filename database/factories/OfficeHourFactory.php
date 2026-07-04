<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OfficeHourFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'academic_year_id' => AcademicYear::factory(),
            'start_time' => '08:00',
            'end_time' => '15:00',
            'status' => 'active',
            'created_by' => User::factory(),
        ];
    }
}
