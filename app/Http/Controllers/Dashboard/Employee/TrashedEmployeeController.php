<?php

namespace App\Http\Controllers\dashboard\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class TrashedEmployeeController extends Controller
{
    public function trashed()
    {
        $employee = Employee::onlyTrashed()->paginate(7);
        $TotalEmployee = $employee->total();
        return view('dashboard.employee.trash.index', [
            'employees' => $employee,
            'TotalEmployee' => $TotalEmployee,
        ]);
    }
    public function restored($id)
    {
        $employee = Employee::onlyTrashed()->findOrFail($id);
        $employee->restored_at = now();
        $employee->save();
        $employee->restore();
        return redirect()->route('employee.trashed');
    }
    public function forceDelete($id)
    {
        $employee = Employee::onlyTrashed()->findOrFail($id);
        $employee->forceDelete();
        return redirect()->route('employee.trashed');
    }

}
