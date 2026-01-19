<?php

namespace App\Http\Controllers\dashboard\Employee;

use App\Http\Controllers\Controller;
use App\Service\EmployeeService;
use Illuminate\Http\Request;

class TrashedEmployeeController extends Controller
{
    public function __construct(
        protected EmployeeService $employeeService
    ) {}
    public function trashed(Request $request)
    {
        $employee = $this->employeeService->getEmployeesForTrashed($request->all());
        return view('dashboard.employee.trash.index', [
            'employees' => $employee['employees'],
            'TotalEmployee' => $employee['total'],
        ]);
    }
    public function restored($id)
    {
        $this->employeeService->restored($id);
        return redirect()->route('employee.trashed');
    }
    public function forceDelete($id)
    {
        $this->employeeService->forceDeleteEmployee($id);
        return redirect()->route('employee.trashed');
    }
}
