<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicYearFactory extends Factory
{
    public function definition(): array
    {
        $year = fake()->numberBetween(2024, 2030);

        return [
            'name' => $year.'-'.($year + 1),
            'starts_on' => "$year-04-01",
            'ends_on' => ($year + 1).'-03-31',
            'is_current' => false,
        ];
    }
}
