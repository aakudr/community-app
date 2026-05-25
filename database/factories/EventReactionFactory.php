<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\EventReaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventReactionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'user_id' => User::factory(),
            'type' => 'like',
            'created_at' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
