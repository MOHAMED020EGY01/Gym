<?php

namespace App\Service;

use App\Actions\File\Fileload;
use App\DTOs\EmployeeData;
use App\Models\Employee;
use App\Repositories\EmployeeRepository;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmployeeService
{
    private $perPage = 15;

    public function __construct(
        protected EmployeeRepository $employeeRepository,
        protected Fileload $fileload
    ) {
    }

    /**
     * Summary of getEmployeesForDashboard
     * @param array $filters
     * @return array{branches: \Illuminate\Support\Collection, employees: \Illuminate\Contracts\Pagination\LengthAwarePaginator, total: int, typeSalaries: array}
     */
    public function getEmployeesForDashboard(array $filters): array
    {
        return [
            'employees' => $this->employeeRepository->getPaginatedFiltered($filters, $this->perPage),
            'total' => $this->employeeRepository->getCount(),
            'branches' => $this->employeeRepository->getBranchList(),
            'typeSalaries' => $this->employeeRepository->getTypeSalaries(),
        ];
    }
    public function getEmployeesForTreashed(array $filters): array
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
         DB::transaction(function () use ($data) {
            $imagePath = null;
            if ($data->image) {
                $imageNew = $this->fileload->uploadSingle($data->image, ['folder' => 'employee']);
                if ($imageNew['status']) {
                    $imagePath = $imageNew['data'];
                } else {
                    return [
                        'status' => $imageNew['status'],
                        'message' => $imageNew['message'],
                    ];
                }
            }

            $employee = $this->employeeRepository->create([
                'name' => $data->name,
                'phone' => $data->phone,
                'password' => Hash::make($data->password),
                'branche_id' => $data->branche_id ?? null,
                'type_salary' => $data->type_salary,
                'amount_due' => $data->amount_due ?? 0,
                'image' => $imagePath,
            ]);

            if($employee){
                return $this->message('Employee created successfully',true);
            }
        });
        return $this->message('Employee not created',false);
    }

    /**
     * Summary of updateEmployee
     * @param Employee $employee
     * @param EmployeeData $data
     * @return array
     */
    public function updateEmployee(Employee $employee, EmployeeData $data): array
    {
        DB::transaction(function () use ($employee, $data) {
            $updateData = [
                'name' => $data->name,
                'phone' => $data->phone,
                'branche_id' => $data->branche_id ?? null,
                'type_salary' => $data->type_salary,
                'amount_due' => $data->amount_due,
            ];

            if ($data->password) {
                $updateData['password'] = Hash::make($data->password);
            }

            $oldImage = $employee->image;
            $newImage['status'] = false;
            if ($data->image) {
                $newImage = $this->updateImage($data->image);
                if ($newImage['status']) {
                    $updateData['image'] = $newImage['data'];
                }
            }

            $result = $this->employeeRepository->update($employee, $updateData);

            if ($result) {
                if ($newImage['status']) {
                    $this->deleteImage($oldImage);
                }
                return $this->message('Employee updated successfully',true);
            }
        });
        return $this->message('Employee not updated ',false);
    }

    /**
     * Summary of deleteEmployee
     * @param Employee $employee
     * @return array
     */
    public function deleteEmployee(Employee $employee): array
    {
        DB::transaction(function () use ($employee) {
            $result = $this->employeeRepository->delete($employee);
            if ($result) {
                return $this->message('Employee deleted successfully',true);
            }
        });
        return $this->message('Employee not deleted',false);
    }
    /**
     * Summary of restored
     * @param int $id
     * @return array
     */
    public function restored(int $id): array
    {
        DB::transaction(function () use ($id) {
            $employee = $this->employeeRepository->findTrashedById($id);
            if (!$employee) {
                return $this->message('Employee not found',false);
            }
            $result = $this->employeeRepository->restore($employee);
            if ($result) {
                $employee->restored_at = now();
                $employee->save();
                return $this->message('Employee restored successfully',true);
            }
        });
        return $this->message('Employee not restored',false);
    }

    /**
     * Summary of ForceDeleteEmployee
     * @param int $id
     * @return array
     */
    public function ForceDeleteEmployee(int $id): array
    {
        DB::transaction(function () use ($id) {
            $employee = $this->employeeRepository->findTrashedById($id);
            if (!$employee) {
                return $this->message('Employee not found',false);
            }
            $oldImage = $employee->image;
            $result = $this->employeeRepository->forceDelete($employee);

            if ($result) {
                $this->deleteImage($oldImage);
                return $this->message('Employee force delete successfully', true);
            }
        });
        return $this->message('Employee not force deleted', false);
    }

    //****************** Helper Functions ****************** *//
    private function deleteImage(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            unlink(public_path($path));
        }
    }

    private function updateImage(UploadedFile $data): array
    {
        $imageNew = $this->fileload->uploadSingle($data, ['folder' => 'employee']);
        if ($imageNew['status']) {
            return $this->message($imageNew['message'], true);
        }
        return $this->message($imageNew['message'], false);
    }

    public function message(string $message, bool $type = false): array
    {
        return [
            'status' => $type,
            'message' => $message,
        ];
    }
}
