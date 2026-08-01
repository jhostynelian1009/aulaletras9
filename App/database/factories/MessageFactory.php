<?php

namespace Database\Factories;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MessageFactory extends Factory
{
    protected $model = Message::class;

    public function definition(): array
    {
        return [
            'sender_id' => User::factory()->teacher(),
            'recipient_id' => User::factory()->student(),
            'subject' => fake()->sentence(),
            'body' => fake()->paragraph(),
            'read_at' => null,
        ];
    }
}
