<?php

use App\Http\Controllers\Dashboard\EmployeeController;
use Illuminate\Support\Facades\Route;


Route::get('/employee/modal/create', [EmployeeController::class, 'loadModalCreate'])->name('employee.modal.create');
Route::get('/employee/modal/edit/{employee}', [EmployeeController::class, 'loadModalEdit'])->name('employee.modal.edit');
Route::get('/employee/modal/delete/{employee}', [EmployeeController::class, 'loadModalDelete'])->name('employee.modal.delete');
Route::resource('employee', EmployeeController::class);
