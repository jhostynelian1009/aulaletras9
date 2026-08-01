<?php

namespace Database\Factories;

use App\Enums\ContentType;
use App\Models\Content;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContentFactory extends Factory
{
    protected $model = Content::class;

    public function definition(): array
    {
        return [
            'unit_id' => Unit::factory(),
            'title' => fake()->sentence(4),
            'type' => ContentType::TEXT,
            'body' => fake()->paragraphs(3, true),
            'url' => null,
            'file_path' => null,
            'position' => fake()->numberBetween(1, 10),
            'published_at' => now(),
        ];
    }
}
