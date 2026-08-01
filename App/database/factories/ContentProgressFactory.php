<?php

namespace Database\Factories;

use App\Models\Content;
use App\Models\ContentProgress;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContentProgressFactory extends Factory
{
    protected $model = ContentProgress::class;

    public function definition(): array
    {
        return [
            'content_id' => Content::factory(),
            'student_id' => User::factory()->student(),
            'completed_at' => now(),
        ];
    }
}
