<?php

namespace Database\Factories;

use App\Models\Forum;
use App\Models\ForumPost;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ForumPostFactory extends Factory
{
    protected $model = ForumPost::class;

    public function definition(): array
    {
        return [
            'forum_id' => Forum::factory(),
            'user_id' => User::factory()->student(),
            'parent_id' => null,
            'body' => fake()->paragraph(),
        ];
    }
}
