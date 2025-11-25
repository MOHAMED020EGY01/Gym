<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $date_from = $request?->SearchByDateFrom;
        $date_to = $request?->SearchByDateTo;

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


    public function show(Request $request, $date)
    {

        $paidSalary = (float) $request?->SearchByPaidSalary;

        $query = Payroll::with('employee')->whereHas('employee', function ($q) use ($request) {
            $q->filter($request->only('SearchByName', 'SearchByPhone', 'SearchByAmountDue'));

        })->when($request->has('SearchByPaidSalary'), function ($q) use ($paidSalary) {
            $q->where('paid_salary', '>=', $paidSalary);
        })->where('date', $date);


        $payrolls = $query->paginate(10);


        $totals = Payroll::select(
            'employee_id',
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
        return view('dashboard.Payrolls.show', compact('payrolls', 'totals', 'date'));
    }



    public function store(Request $request, Payroll $payroll)
    {

        $validator = Validator::make($request->all(), [
            'paid_salary' => 'required|numeric|lte:' . $payroll->amount_due,
        ]);


        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }


        $total = $payroll->paid_salary + $request->paid_salary;
        if ($total > $payroll->amount_due) {
            return response()->json([
                'errors' => 'The total amount is greater than the amount due'
            ], 422);
        }


        $payroll->update([
            'paid_salary' => $total,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payroll updated successfully',
            'redirect' => route('payrolls.show', $payroll->date)
        ]);
    }
}
