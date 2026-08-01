<?php

namespace Database\Factories;

use App\Enums\ActivityStatus;
use App\Enums\ActivityType;
use App\Models\Activity;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActivityFactory extends Factory
{
    protected $model = Activity::class;

    public function definition(): array
    {
        return [
            'unit_id' => Unit::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'type' => ActivityType::QUIZ,
            'max_score' => 10.00,
            'opens_at' => now(),
            'due_at' => now()->addDays(7),
            'attempts_allowed' => 1,
            'allow_late_submissions' => false,
            'status' => ActivityStatus::PUBLISHED,
        ];
    }
}
