<?php

namespace Database\Factories;

use App\Models\OfficeHour;
use App\Models\OfficeHourEvent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OfficeHourEventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'office_hour_id' => OfficeHour::factory(),
            'event_type' => 'period',
            'title' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'start_time' => '09:00',
            'end_time' => '09:45',
            'duration' => 45,
            'color' => '#1976D2',
            'sort_order' => 1,
            'status' => 'active',
            'created_by' => User::factory(),
        ];
    }

    public function officeOpen(): self
    {
        return $this->state(fn () => [
            'event_type' => OfficeHourEvent::TYPE_OFFICE_OPEN,
            'title' => 'Office Open',
            'start_time' => '08:00',
            'end_time' => '08:05',
            'duration' => 5,
            'sort_order' => 1,
        ]);
    }
}
