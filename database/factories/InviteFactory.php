<?php

namespace Database\Factories;

use App\Models\Invite;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class InviteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'email' => fake()->unique()->safeEmail(),
            'token' => Str::random(40),
            'expires_at' => fake()->dateTimeBetween('+1 day', '+2 weeks'),
            'used_at' => null,
            'created_by' => User::factory(),
        ];
    }

    public function used(): static
    {
        return $this->state(fn () => [
            'used_at' => fake()->dateTimeBetween('-3 days', 'now'),
        ]);
    }
}
