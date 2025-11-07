<?php

namespace App\Service;

use App\Repositories\EmployeeRepository;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Actions\File\Fileload;

class EmployeeService
{
    private function getValidationRules($employee = null, $password = "nullable")
    {
        return [
            'name' => 'sometimes|string|min:3|max:100',
            'phone' => 'sometimes|string|max:15|unique:employees,phone,' . ($employee?->id ?? 'NULL'),
            'password' => ($password ?: 'nullable') . '|string|max:15|confirmed',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'branche_id' => 'sometimes|exists:branches,id',
            'type_salary' => 'sometimes|in:daily,weekly,monthly',
            'amount_due' => 'sometimes|numeric|max:99999',
        ];
    }

    private $employeeRepository;
    private $fileload;
    /**
     * Summary of __construct
     * @param \App\Repositories\EmployeeRepository $employeeRepository
     * @param \App\Actions\File\Fileload $fileload
     */
    public function __construct(EmployeeRepository $employeeRepository, Fileload $fileload)
    {
        $this->employeeRepository = $employeeRepository;
        $this->fileload = $fileload;
    }

    public function index() {}

    /**
     * Summary of store
     * @param mixed $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store($request)
    {
        $validator = Validator::make($request->all(), $this->getValidationRules(null, "required"));

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'errors' => $validator->errors()->messages(),
            ]);
        }
        $imageStore = null;
        if($request->hasFile('image')) {
            $imageStore = $this->fileload->loadSingle($request, 'image', [
                'prefix' => 'employee_',
                'folder' => 'employee',
                'allowed_types' => ['jpg', 'jpeg', 'png', 'gif', 'svg'],
                'max_size' => 2048,
            ]);
        }

        $this->employeeRepository->create($request->all(), $imageStore);

        return response()->json([
            'status' => 201,
            'message' => 'Employee created successfully',
        ]);
    }

    /**
     * Summary of update
     * @param mixed $request
     * @param mixed $employee
     * @return \Illuminate\Http\JsonResponse
     */
    public function update($request, $employee)
    {
        $validator = Validator::make($request->all(), $this->getValidationRules($employee, "nullable"));
        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'errors' => $validator->errors()->messages(),
            ]);
        }

        $imageStore = null;
        if ($request->hasFile('image')) {
            $imageStore = $this->fileload->loadSingle($request, 'image', [
                'prefix' => 'employee_',
                'folder' => 'employee',
                'allowed_types' => ['jpg', 'jpeg', 'png', 'gif', 'svg'],
                'max_size' => 2048,
            ]);
        }

        $this->employeeRepository->update($employee->id, $request->all(), $imageStore);

        return response()->json([
            'status' => 201,
            'message' => 'Employee updated successfully',
            "location" => route('employee.index'),
        ]);
    }

    /**
     * Summary of delete
     * @param mixed $employee
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete($employee)
    {
        if ($employee->image) {
            unlink(public_path($employee->image));
        }
        $this->employeeRepository->delete($employee->id);
        return response()->json([
            'status' => 202,
            'message' => 'Employee deleted successfully',
            "location" => route('employee.index'),
        ]);
    }
}
