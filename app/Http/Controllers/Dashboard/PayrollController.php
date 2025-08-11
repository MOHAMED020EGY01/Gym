<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   

        $payrolls = DB::table('payrolls')
            ->selectRaw('date, SUM(amount_due) as total_amount, SUM(paid_salary) as total_paid')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();
        $data = $payrolls->groupBy('date');
        
        return view('dashboard.Payrolls.index', compact('payrolls'));
    }

    public function show($date)
    {
        $payrolls = Payroll::
            with('employee')
            ->select('employee_date','employee_id', 'amount_due', 'paid_salary', 'date')
            ->where('date', $date)
            ->get();
        $payroll = Payroll::where('date', $date)->get();
        return view('dashboard.Payrolls.show', compact('payrolls','payroll'));
    }



    public function update(Request $request, $employee_date){
        $payroll = Payroll::findOrFail($employee_date);
        $request->validate([
            'paid_salary' => 'required|numeric|lte:' . $payroll->amount_due,
        ]);
        $payroll->update([
            'paid_salary' => $request->paid_salary,
        ]);
        return redirect()->route('payrolls.show', $payroll->date);
    }
}
