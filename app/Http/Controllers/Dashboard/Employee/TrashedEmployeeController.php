<?php

namespace App\Http\Controllers\dashboard\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Service\EmployeeService;
use Illuminate\Http\Request;

class TrashedEmployeeController extends Controller
{
    public function __construct(
        protected EmployeeService $employeeService
    ){}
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
        $this->employeeService->restored($id);
        return redirect()->route('employee.trashed');
    }
    public function forceDelete($id)
    {
        $employee = Employee::onlyTrashed()->findOrFail($id);
        $employee->forceDelete();
        return redirect()->route('employee.trashed');
    }

}
