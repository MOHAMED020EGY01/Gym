<?php

namespace App\Http\Controllers\dashboard\Employee;

use App\Http\Controllers\Controller;
use App\Models\Branche;
use App\Models\Employee;
use App\Models\Role;
use Illuminate\Http\Request;

class LoadModelEmployeeController extends Controller
{

    public $branches;
    public $type_salaries;
    public $status;
    public function __construct()
    {

        $this->branches = Branche::pluck('name', 'id');
        $this->type_salaries = Employee::TYPE_SALARY;
        $this->status = Employee::STATUS;
    }

        //************** Function Load Modal ************//
    //* Load Modal Create Edit Delete
    public function loadModalCreate()
    {
        return view('dashboard.employee.modal.ModalCreateEmployee', [
            'branches' => $this->branches,
            'typeSalaries' => $this->type_salaries,
            'status' => $this->status,
        ]);
    }

    public function loadModalEdit(Employee $employee)
    {
        return view('dashboard.employee.modal.ModalEditEmployee', [
            'employee' => $employee,
            'branches' => $this->branches,
            'typeSalaries' => $this->type_salaries,
            'status' => $this->status,
            'roles' => Role::pluck('name','id'),
        ]);
    }

    public function loadModalDelete(Employee $employee)
    {
        return view('dashboard.employee.modal.ModalDeleteEmployee', [
            'id' => $employee->id,
        ]);
    }

    //* Load Modal Trashed  Fn => Restored ForceDelete
    public function loadTrashedModalRestored($id)
    {
        $employee = Employee::onlyTrashed()->find($id);
        return view('dashboard.employee.trash.model.restored', [
            'id' => $employee->id,
        ]);
    }

    public function loadTrashedModalForceDelete($id)
    {
        $employee = Employee::onlyTrashed()->find($id);
        return view('dashboard.employee.trash.model.forceDelete', [
            'id' => $employee->id,
        ]);
    }
}
