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
                INSERT INTO payrolls (employee_date,employee_id, amount_due, paid_salary,date)
                SELECT 
                    CONCAT(e.id,'_', CURRENT_DATE()),
                    e.id,
                    e.amount_due,
                    0,
                    CURRENT_DATE()
                FROM 
                    employees e
                WHERE (
                    (
                        e.type_salary = 'daily' AND CURRENT_DATE() >= e.created_at
                    )
                    OR (
                        e.type_salary = 'weekly' AND 
                        DAYOFWEEK(e.created_at) = DAYOFWEEK(CURRENT_DATE())  AND
                        CURRENT_DATE() >= e.created_at
                    )
                    OR (
                        e.type_salary = 'monthly' AND 
                        DAY(e.created_at) = DAY(CURRENT_DATE()) AND
                        CURRENT_DATE() >= e.created_at
                ))
                AND NOT EXISTS (
                        SELECT 1 FROM payrolls p 
                    WHERE p.employee_id = e.id AND p.date = CURRENT_DATE()
                );
            ");

            $this->info('Paid salaries updated successfully.');

            //     $this->info('Enter loop employee Name :' . $employee->name);
            //     $CheckData = !$employee->payrolls->isEmpty();
            //     if ($CheckData) {
            //         $CreateData = false;
            //     } else {
            //         $CreateData = true;
            //     }
            //     $this->info('CheckData : ' . $CheckData);
            //     $this->info('CreateData : ' . $CreateData);
            //     switch ($employee->type_salary) {
            //         case 'daily':
            //             $this->info('Enter daily : ' . ($CheckData && $employee->payrolls->last()->date == now()->subDay()->format('Y-m-d')));
            //             if ($CheckData && $employee->payrolls->last()->date == now()->subDay()->format('Y-m-d')) {
            //                 $CreateData = true;
            //                 $this->info('Daily enter the Condition : ' . $CreateData);
            //             }
            //             $this->info('Daily outer the Condition : ' . $CreateData);
            //             break;
            //         case 'weekly':
            //             $this->info('Enter weekly : ' . ($CheckData && $employee->payrolls->last()->date == now()->subWeek()->format('Y-m-d')));
            //             if ($CheckData && $employee->payrolls->last()->date == now()->subWeek()->format('Y-m-d')) {
            //                 $CreateData = true;
            //                 $this->info('Weekly enter the Condition : ' . $CreateData);
            //             }
            //             $this->info('Weekly outer the Condition : ' . $CreateData);
            //             break;
            //         case 'monthly':
            //             $this->info('Enter monthly : ' . ($CheckData && $employee->payrolls->last()->date == now()->subMonth()->format('Y-m-d')));
            //             if ($CheckData && $employee->payrolls->last()->date == now()->subMonth()->format('Y-m-d')) {
            //                 $CreateData = true;
            //                 $this->info('Monthly enter the Condition : ' . $CreateData);
            //             }
            //             $this->info('Monthly outer the Condition : ' . $CreateData);
            //             break;
            //         default:
            //             $CreateData = true;
            //             break;
            //     }
            //     $this->info('CreateData Start : ' . $CreateData);
            //     if ($CreateData) {
            //         $employee->payrolls()->create([
            //             'employee_id' => $employee->id,
            //             'amount_due' => $employee->amount_due,
            //             'paid_salary' => $employee->amount_due,
            //             'date' => now()->format('Y-m-d'),
            //         ]);
            //         $this->info('CreateData Done : ' . $CreateData);
            //     }
            // }
            $this->info('Paid salaries updated successfully.');
        } catch (\Exception $e) {
            $this->error($e->getMessage());
        }
    }
}
