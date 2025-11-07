<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Branche;
use App\Models\Employee;
use App\Service\EmployeeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class EmployeeController extends Controller
{

    private $employeeService;
    public $branches;
    public $type_salaries;
    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
        $this->branches = Branche::pluck('name', 'id');
        $this->type_salaries = Employee::TYPE_SALRY;
    }
    /**
     * Display All Employee in the Page View dashboard.employee.index
     */
    public function index()
    {
        $TotalEmployee = Employee::count();
        $employeesQuery = Employee::filter(request()->only(['SearchByName', 'SearchByPhone', 'SearchByBranch']));

        $employees = $employeesQuery->with('branche')->orderBy('created_at', 'desc')->paginate(7);
        return view('dashboard.employee.index', [
            'employees' => $employees,
            'TotalEmployee' => $TotalEmployee,
            'branches' => $this->branches,
            'type_salaries' => $this->type_salaries,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->ajax()) {
            return $this->employeeService->store($request);
        }

        return redirect()->route('employee.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {}
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        if ($request->ajax()) {
            return $this->employeeService->update($request, $employee);
        }
    }

    /**
     * Summary of destroy
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Employee $employee
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request, Employee $employee)
    {
        if ($request->ajax()) {
            return $this->employeeService->delete($employee);
        }
        return redirect()->route('employee.index');
    }


    public function loadModalCreate()
    {
        return view('dashboard.employee.ModelCreateEmployee', [
            'branches' => $this->branches,
            'type_salaries' => $this->type_salaries,
        ]);
    }

    public function loadModalEdit(Employee $employee)
    {
        return view('dashboard.employee.ModelEditEmployee', [
            'employee' => $employee,
            'branches' => $this->branches,
            'type_salaries' => $this->type_salaries,
        ]);
    }

    public function loadModalDelete(Employee $employee)
    {
        return view('dashboard.employee.ModelDeleteEmployee', [
            'id' => $employee->id,
        ]);
    }
}
