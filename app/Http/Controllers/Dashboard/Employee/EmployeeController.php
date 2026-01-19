<?php

namespace App\Http\Controllers\Dashboard\Employee;

use App\DTOs\EmployeeData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Employee\StoreEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Service\EmployeeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function __construct(
        protected EmployeeService $employeeService
    ) {}

    public function index(Request $request)
    {
        // Controller delegates retrieval to Service too
        $data = $this->employeeService->getEmployeesForDashboard($request->all());
        return view('dashboard.employee.index', [
            'employees' => $data['employees'],
            'total' => $data['total'],
            'branches' => $data['branches'],
            'typeSalaries' => $data['typeSalaries'],
        ]);
    }

    public function store(StoreEmployeeRequest $request): JsonResponse
    {
        $result = $this->employeeService->createEmployee(EmployeeData::fromRequest($request));
        if ($result['status']) {
            return response()->json([
                'status' => 201,
                'message' => $result['message'],
                'location' => route('employee.index'),
            ]);
        }
        return response()->json([
            'status' => 404,
            'message' => $result['message'],
            'location' => route('employee.index'),
        ]);
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): JsonResponse
    {
        $result = $this->employeeService->updateEmployee(
            $employee,
            EmployeeData::fromRequest($request)
        );
        if ($result['status']) {
            return response()->json([
                'status' => 200,
                'message' => 'Employee updated successfully',
                'location' => route('employee.index'),
            ]);
        }
        return response()->json([
            'status' => 404,
            'message' => $result['message'],
            'location' => route('employee.index'),
        ]);
    }

    public function destroy(Employee $employee): JsonResponse
    {
        $result = $this->employeeService->deleteEmployee($employee);
        if ($result['status']) {
            return response()->json([
                'status' => 200,
                'message' => 'Employee deleted successfully',
                'location' => route('employee.index'),
            ]);
        }
        return response()->json([
            'status' => 404,
            'message' => $result['message'],
            'location' => route('employee.index'),
        ]);
    }
}
