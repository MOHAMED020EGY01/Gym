<?php

namespace Database\Factories;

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
        return [
            'name'        => $this->faker->name(),
            'phone'       => $this->faker->unique()->numerify('010########'),
            'password'    => Hash::make('12345678'), // ممكن تخليها random كمان لو عايز
            'branche_id'  => $this->faker->numberBetween(1, 5), // بافتراض عندك فروع 5 مثلاً
            'type_salary' => $this->faker->randomElement(['daily', 'weekly', 'monthly']),
            'amount_due'  => $this->faker->numberBetween(200, 10000),
            'image'       => null, // زي ما طلبت نسيبها
    
            // created_at و updated_at تواريخ عشوائية من 2024 لحد النهارده
            'created_at'  => $this->faker->dateTimeBetween('2024-01-01', 'now'),
            'updated_at'  => $this->faker->dateTimeBetween('2024-01-01', 'now'),
        ];
    }
}
