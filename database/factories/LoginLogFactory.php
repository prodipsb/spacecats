<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LoginLog>
 */
class LoginLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'activity_log' => $this->faker->randomElement([
                'User logged in',
                'User logged out',
                'Password changed',
                'Session expired',
                'Two-factor authentication enabled',
                'Two-factor authentication disabled',
            ]),
            'created_at' => $this->faker->dateTimeBetween('-60 days', 'now'),
        ];
    }
}
