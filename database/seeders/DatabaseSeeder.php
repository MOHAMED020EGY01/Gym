<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Branche;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\StandardSubscription;
use App\Models\Subscriber;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        //Branche::factory()->count(5)->create();
        Employee::factory()->count(20)->create();
        //StandardSubscription::factory()->count(20)->create();
        //Subscriber::factory()->count(1000)->create();
    }
}
