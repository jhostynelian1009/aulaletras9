<?php

namespace Database\Factories;

use App\Models\Announcement;
use App\Models\Parallel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnnouncementFactory extends Factory
{
    protected $model = Announcement::class;

    public function definition(): array
    {
        return [
            'author_id' => User::factory()->teacher(),
            'parallel_id' => Parallel::factory(),
            'title' => fake()->sentence(),
            'body' => fake()->paragraph(),
            'published_at' => now(),
            'expires_at' => now()->addDays(14),
        ];
    }
}
