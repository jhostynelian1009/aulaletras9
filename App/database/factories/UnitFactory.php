<?php

namespace Database\Factories;

use App\Enums\UnitStatus;
use App\Models\TeachingAssignment;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

class UnitFactory extends Factory
{
    protected $model = Unit::class;

    public function definition(): array
    {
        return [
            'teaching_assignment_id' => TeachingAssignment::factory(),
            'title' => 'Unidad '.fake()->numberBetween(1, 10).': '.fake()->sentence(3),
            'description' => fake()->paragraph(),
            'position' => fake()->numberBetween(1, 5),
            'status' => UnitStatus::PUBLISHED,
        ];
    }
}
