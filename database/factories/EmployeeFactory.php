<?php

namespace Database\Factories;

use App\Models\Branche;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $branches = Branche::pluck('id')->toArray();
        return [
            'name'        => $this->faker->name(),
            'phone'       => $this->faker->unique()->numerify('010########'),
            'password'    => Hash::make('12345678'),
            'branche_id'  => $this->faker->randomElement($branches),
            'type_salary' => $this->faker->randomElement(['daily', 'weekly', 'monthly']),
            'amount_due'  => $this->faker->numberBetween(200, 10000),
            'image'       => null, 
    
            // created_at و updated_at تواريخ عشوائية من 2024 لحد النهارده
            'created_at'  => $this->faker->dateTimeBetween('2024-01-01', 'now'),
            'updated_at'  => $this->faker->dateTimeBetween('2024-01-01', 'now'),
        ];
    }
}
