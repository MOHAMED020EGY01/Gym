<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subscriber>
 */
class SubscriberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'phone' => $this->faker->unique()->numerify('010########'),
            'code' => strtoupper(Str::random(6)),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'branche_id' => \App\Models\Branche::inRandomOrder()->first()?->id,
            'created_at' => $this->faker->dateTimeBetween('2023-01-01', '2025-12-31'),
            'updated_at' => now(),
        ];
    }
}
