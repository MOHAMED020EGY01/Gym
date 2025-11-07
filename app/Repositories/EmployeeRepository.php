<?php

namespace App\Repositories;

use App\Models\Employee;
use Illuminate\Support\Facades\Hash;

class EmployeeRepository
{
    public $employee;

    /**
     * Summary of __construct
     * @param \App\Models\Employee $employee
     */
    public function __construct(Employee $employee)
    {
        $this->employee = $employee;
    }
    /**
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return $this->employee->all();
    }

    /**
     * Summary of getOne
     * @param mixed $id
     * @return Employee|Employee[]|\Illuminate\Database\Eloquent\Collection|\Illuminate\Database\Eloquent\Model|null
     */
    public function getOne($id)
    {
        return $this->employee->find($id);
    }

    /**
     * Summary of store
     * @param mixed $data
     * @param mixed $image
     * @return void
     */
    public function store($data, $image = null): void
    {
        $data['password'] = Hash::make($data['password']);
        if ($image) {
            $data['image'] = $image;
        }
        $this->employee->create($data);
    }

    /**
     * Summary of update
     * @param mixed $id
     * @param mixed $data
     * @return void
     */
    public function update($id, $data, $image = null): void
    {
        $employee = $this->employee->findOrFail($id);
        if ($image) {
            if ($employee->image) {
                unlink(public_path($employee->image));
            }
            $data['image'] = $image;
        } else {
            $data['image'] = $employee->image;
        }

        /**
         * update data if change only
         */
        $employee->fill($data);
        if ($employee->isDirty()) {
            $employee->save();
        }
    }

    /**
     * Summary of delete
     * @param mixed $id
     * @return void
     */
    public function delete($id)
    {
        $employee = $this->employee->findOrFail($id);
        if ($employee->image) {
            unlink(public_path($employee->image));
        }
        $employee->delete();
    }
}
