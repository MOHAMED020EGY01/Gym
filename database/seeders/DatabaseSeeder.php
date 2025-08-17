<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Branche;
use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // Payroll::create([
        //     'employee_id' => 1,
        //     'paid_salary' => 1000,
        //     'date' => now(),
        // ]);

        Branche::factory()->count(5)->create();
        Employee::factory()->count(100)->create();
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        //\App\Models\StandardSubscription::factory()->count(20)->create();
        //\App\Models\Subscriber::factory()->count(1000)->create();
    }
}
