<?php

namespace App\Service;

use App\Actions\File\Fileload;
use App\DTOs\EmployeeData;
use App\Models\Employee;
use App\Repositories\EmployeeRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class EmployeeService
{
    private int $perPage = 15;

    public function __construct(
        protected EmployeeRepository $employeeRepository,
        protected Fileload $fileload
    ) {}

    public function getEmployeesForDashboard(array $filters): array
    {
        return [
            'employees' => $this->employeeRepository->getPaginatedFiltered($filters, $this->perPage),
            'total' => $this->employeeRepository->getCount(),
            'branches' => $this->employeeRepository->getBranchList(),
            'typeSalaries' => $this->employeeRepository->getTypeSalaries(),
        ];
    }
    public function getEmployeesForTrashed(array $filters): array
    {
        return [
            'employees' => $this->employeeRepository->getPaginatedFilteredTrashed($filters, $this->perPage),
            'total' => $this->employeeRepository->getCountTrashed(),
        ];
    }


    /**
     * Summary of createEmployee
     * @param EmployeeData $data
     * @return array
     */
    public function createEmployee(EmployeeData $data): array
    {
        try {
            return DB::transaction(function () use ($data) {

                $imagePath = $data->image ? $this->fileload
                    ->uploadSingle($data->image, ['folder' => 'employee']) : null;

                $this->employeeRepository->create([
                    'name'        => $data->name,
                    'phone'       => $data->phone,
                    'password'    => Hash::make($data->password),
                    'branche_id'  => $data->branche_id ?? null,
                    'type_salary' => $data->type_salary,
                    'amount_due'  => $data->amount_due ?? 0,
                    'image'       => $imagePath,
                ]);


                return $this->message('Employee created successfully', true);
            });
        } catch (Throwable $e) {
            report($e);
            return $this->message(
                'Employee not created: ' . $e->getMessage(),
                false
            );
        }
    }

    /**
     * Summary of updateEmployee
     * @param Employee $employee
     * @param EmployeeData $data
     * @return array
     */
    public function updateEmployee(Employee $employee, EmployeeData $data): array
    {
        try {
            return DB::transaction(function () use ($employee, $data) {
                $updateData = [
                    'name'       => $data->name,
                    'phone'      => $data->phone,
                    'branche_id' => $data->branche_id ?? null,
                    'type_salary' => $data->type_salary,
                    'amount_due' => $data->amount_due,
                    'status'     => $data->status,
                    'role_id'    => $data->role_id,
                ];

                $oldImage = $employee->image;
                $newImage = null;
                if ($data->image) {
                    $newImage = $this->fileload
                        ->uploadSingle($data->image, ['folder' => 'employee']);
                    $updateData['image'] = $newImage;
                }

                $this->employeeRepository->update($employee, $updateData);

                if ($newImage) {
                    $this->deleteImage($oldImage);
                }
                return $this->message(
                    'Employee updated successfully',
                    true
                );
            });
        } catch (Throwable $e) {
            report($e);
            return $this->message(
                'Employee not updated: ' . $e->getMessage(),
                false
            );
        }
    }

    /**
     * Summary of deleteEmployee
     * @param Employee $employee
     * @return array
     */
    public function deleteEmployee(Employee $employee): array
    {
        try {
            return DB::transaction(function () use ($employee) {
                $this->employeeRepository->delete($employee);
                return $this->message('Employee deleted successfully', true);
            });
        } catch (Throwable $e) {
            report($e);
            return $this->message(
                'Employee not deleted: ' . $e->getMessage(),
                false
            );
        }
    }
    /**
     * Summary of restored
     * @param int $id
     * @return array
     */
    public function restored(int $id): array
    {
        try {
            return DB::transaction(function () use ($id) {
                $employee = $this->employeeRepository->findTrashedById($id);
                if (!$employee) {
                    throw new RuntimeException("Employee not found");
                }
                $this->employeeRepository->restore($employee);

                $employee->restored_at = now();
                $employee->save();
                return $this->message(
                    'Employee restored successfully',
                    true
                );
            });
        } catch (Throwable $e) {
            report($e);
            return $this->message(
                'Employee not restored: ' . $e->getMessage(),
                false
            );
        }
    }

    /**
     * Summary of ForceDeleteEmployee
     * @param int $id
     * @return array
     */
    public function forceDeleteEmployee(int $id): array
    {
        try {
            return DB::transaction(function () use ($id) {
                $employee = $this->employeeRepository->findTrashedById($id);
                if (!$employee) {
                    throw new RuntimeException("Employee not found");
                }
                $oldImage = $employee->image;
                $this->employeeRepository->forceDelete($employee);

                $this->deleteImage($oldImage);
                return $this->message(
                    'Employee force delete successfully',
                    true
                );
            });
        } catch (Throwable $e) {
            report($e);
            return $this->message(
                'Employee not force deleted: ' . $e->getMessage(),
                false
            );
        }
    }

    //****************** Helper Functions ****************** *//
    private function deleteImage(?string $path): void
    {
        if ($path) {
            $path = str_replace('storage/', '', $path);
            if(Storage::disk('public')->exists($path)){
                Storage::disk('public')->delete($path);
            }
        }
    }

    public function message(string $message, bool $status = false): array
    {
        return compact('status', 'message');
    }
}
