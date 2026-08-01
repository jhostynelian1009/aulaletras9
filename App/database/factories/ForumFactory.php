<?php

namespace Database\Factories;

use App\Models\Forum;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ForumFactory extends Factory
{
    protected $model = Forum::class;

    public function definition(): array
    {
        return [
            'unit_id' => Unit::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'created_by' => User::factory()->teacher(),
            'locked' => false,
        ];
    }
}
