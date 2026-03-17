<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Profile>
 */
class ProfileFactory extends Factory
{
    protected $model = Profile::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => 1,
            'gender' => fake()->randomElement(['male', 'female']),
            'dob' => fake()->date('Y-m-d', '-18 years'),
            'bio' => fake()->paragraph(),
            'skills' => fake()->words(5, true),
            'address' => fake()->address(),
            'avatar' => null,
            'resume' => null,
            'city_id' => null,
            'state_id' => null,
        ];
    }
}
