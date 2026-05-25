<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\EventComment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventCommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'user_id' => User::factory(),
            'content' => fake()->sentences(fake()->numberBetween(1, 3), true),
        ];
    }
}
