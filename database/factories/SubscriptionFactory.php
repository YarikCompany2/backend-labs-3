<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subscription>
 */
class SubscriptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service' => fake()->randomElement(['Netflix', 'Spotify', 'YouTube', 'AWS']),
            'topic' => fake()->sentence(3),
            'payload' => ['key' => 'value', 'data' => fake()->word()],
            'expired_at' => fake()->dateTimeBetween('now', '+1 year'),
        ];
    }
}
