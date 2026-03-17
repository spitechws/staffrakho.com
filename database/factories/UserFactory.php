<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'mobile' => fake()->unique()->numerify('##########'),
            'user_type' => 'seeker',
            'status' => 1,
            'email_verified_at' => now(),
            'password' => 'password', // Plain text - will be hashed by model cast
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Create a job seeker user.
     */
    public function jobSeeker(): static
    {
        return $this->state(fn(array $attributes) => [
            'user_type' => 'seeker',
        ]);
    }

    /**
     * Create an employer user.
     */
    public function employer(): static
    {
        return $this->state(fn(array $attributes) => [
            'user_type' => 'employer',
        ]);
    }
}
