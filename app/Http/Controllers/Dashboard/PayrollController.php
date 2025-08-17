<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $date_from = $request->date_from;
        $date_to   = $request->date_to;
        
        if ($date_from && $date_to) {
            if ($date_from > $date_to) {
                [$date_from, $date_to] = [$date_to, $date_from];
            }
            $payrolls = Payroll::selectRaw('date, SUM(amount_due) as total_amount, SUM(paid_salary) as total_paid , COUNT(employee_id) as total_employee')
                ->whereBetween('date', [$date_from, $date_to])
                ->groupBy('date')
                ->orderBy('date', 'desc')
                ->paginate(3);
        } else {
            $payrolls = Payroll::selectRaw('date, SUM(amount_due) as total_amount, SUM(paid_salary) as total_paid , COUNT(employee_id) as total_employee')
                ->groupBy('date')
                ->orderBy('date', 'desc')
                ->paginate(3);
        }
        return view('dashboard.Payrolls.index', compact('payrolls'));
    }

    // with AjAx
    public function show(Request $request,$date)
    {
        $name = $request->name ?? null;
        $amount_due = $request->amount_due ?? null;
        $query = Payroll::with('employee')
        ->select('employee_date', 'employee_id', 'amount_due', 'paid_salary', 'date')
        ->where('date', $date);
        if($name){
            $query = $query->whereHas('employee', function ($query) use ($name) {
                $query->where('name', 'like', "%{$name}%");
            });
        }
        if($amount_due){
            $query = $query->where('amount_due', $amount_due);
        }
        $payrolls = $query->paginate(10);

        
        $totals = Payroll::select('employee_id',
        DB::raw('SUM(amount_due) as total_amount_due'),
        DB::raw('SUM(paid_salary) as total_paid_salary')
        )
        ->groupBy('employee_id')
        ->get()
        ->keyBy('employee_id');

        if ($request->ajax()) {
            return response()->json([
                'data' => $payrolls->values()->toArray(),
                'totals' => $totals->values()->toArray(),
            ]);
        }
        return view('dashboard.Payrolls.show', compact('payrolls','totals','date'));
    }



    public function store(Request $request, $employee_date)
    {

        $employee_date = Payroll::where('employee_date', $employee_date)->firstOrFail();
        $validator = Validator::make($request->all(), [
            'paid_salary' => 'required|numeric|lte:' . $employee_date->amount_due,
        ]);
        $total = $employee_date->paid_salary + $request->paid_salary;
        if ($total > $employee_date->amount_due) {
            return response()->json([
                'errors' => 'The total amount is greater than the amount due'
            ], 422);
        }

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $employee_date->update([
            'paid_salary' => $total,
        ]);


        return response()->json([
            'success' => true,
            'message' => 'Payroll updated successfully',
            'redirect' => route('payrolls.show', $employee_date->date)
        ]);
    }
}
