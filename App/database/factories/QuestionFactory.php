<?php

namespace Database\Factories;

use App\Enums\QuestionType;
use App\Models\Activity;
use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionFactory extends Factory
{
    protected $model = Question::class;

    public function definition(): array
    {
        return [
            'activity_id' => Activity::factory(),
            'type' => QuestionType::SINGLE_CHOICE,
            'prompt' => fake()->sentence().'?',
            'correct_text' => null,
            'points' => 2.00,
            'position' => fake()->numberBetween(1, 5),
        ];
    }
}
