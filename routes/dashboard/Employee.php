<?php

use App\Http\Controllers\Dashboard\Employee\EmployeeController;
use App\Http\Controllers\dashboard\Employee\LoadModelEmployeeController;
use App\Http\Controllers\dashboard\Employee\TrashedEmployeeController;
use Illuminate\Support\Facades\Route;

//* Load Model in index Employee 
Route::get('/employee/modal/create', [LoadModelEmployeeController::class, 'loadModalCreate'])->name('employee.modal.create');
Route::get('/employee/modal/edit/{employee}', [LoadModelEmployeeController::class, 'loadModalEdit'])->name('employee.modal.edit');
Route::get('/employee/modal/delete/{employee}', [LoadModelEmployeeController::class, 'loadModalDelete'])->name('employee.modal.delete');

//* Load Model in index Trashed 
Route::get('/employee/trashed', [TrashedEmployeeController::class, 'trashed'])->name('employee.trashed');
Route::get('/employee/trashed/modal/restored/{id}', [LoadModelEmployeeController::class, 'loadTrashedModalRestored'])->name('employee.modal.restored');
Route::get('/employee/trashed/modal/forceDelete/{id}', [LoadModelEmployeeController::class, 'loadTrashedModalForceDelete'])->name('employee.modal.forceDelete');

//* Function Trashed Restored ForceDelete
Route::post('/employee/trashed/restored/{id}', [TrashedEmployeeController::class, 'restored'])->name('employee.modal.restored');
Route::delete('/employee/trashed/forceDelete/{id}', [TrashedEmployeeController::class, 'forceDelete'])->name('employee.modal.forceDelete');

//* index store Update Delete
Route::apiResource('employee', EmployeeController::class);
