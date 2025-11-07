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
     * Summary of create
     * @param mixed $data
     * @return Employee
     */
    public function create($data,$image = null)
    {
        $data['password'] = Hash::make($data['password']);
        if($image) {
            $data['image'] = $image;
        }
        return $this->employee->create($data);
    }

    /**
     * Summary of update
     * @param mixed $id
     * @param mixed $data
     * @return bool
     */
    public function update($id, $data ,$image = null)
    {
        $employee = $this->employee->findOrFail($id);
        if($image) {
            if($employee->image){
                unlink(public_path($employee->image));
            }
            $data['image'] = $image;
        }else{
            $data['image'] = $employee->image;
        }
        return $employee->update($data);
    }

    /**
     * Summary of delete
     * @param mixed $id
     * @return void
     */
    public function delete($id)
    {
        $this->employee->destroy($id);
    }
}