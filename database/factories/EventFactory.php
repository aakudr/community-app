<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition(): array
    {
        $startsAt = fake()->dateTimeBetween('-1 month', '+2 months');
        $endsAt = fake()->boolean(80)
            ? (clone $startsAt)->modify('+'.fake()->numberBetween(1, 6).' hours')
            : null;

        return [
            'user_id' => User::factory(),
            'title' => ucfirst(fake()->words(fake()->numberBetween(2, 5), true)),
            'description' => fake()->optional()->paragraphs(fake()->numberBetween(1, 2), true),
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
        ];
    }
}
