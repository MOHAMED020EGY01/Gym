<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdatePaidSalary extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-paid-salary';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            DB::statement("
                INSERT INTO payrolls (id,employee_id, amount_due, paid_salary,date)
                SELECT 
                    UUID(),
                    e.id,
                    e.amount_due,
                    0,
                    CURDATE()
                FROM 
                    employees e
                WHERE (
                    (
                        e.type_salary = 'daily' AND CURDATE() >= e.created_at
                    )
                    OR (
                        e.type_salary = 'weekly' AND 
                        DAYOFWEEK(e.created_at) = DAYOFWEEK(CURDATE())  AND
                        CURDATE() >= e.created_at
                    )
                    OR (
                        e.type_salary = 'monthly' AND 
                        DAY(e.created_at) = DAY(CURDATE()) AND
                        CURDATE() >= e.created_at
                ))
                AND NOT EXISTS (
                        SELECT 1 FROM payrolls p 
                    WHERE p.employee_id = e.id AND p.date = CURDATE()
                );
            ");

            $this->info('Paid salaries updated successfully.');
        } catch (\Exception $e) {
            $this->error($e->getMessage());
        }
    }
}
