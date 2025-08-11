<?php

use App\Http\Controllers\Dashboard\EmployeeController;
use Illuminate\Support\Facades\Route;


Route::get('/employee', [EmployeeController::class, 'index'])->name('employee.index');
Route::get('/employee/edit/{employee}', [EmployeeController::class, 'edit'])->name('employee.edit');
Route::get('/employee/delete/{employee}', [EmployeeController::class, 'delete'])->name('employee.delete');
Route::get('/employee/create', [EmployeeController::class, 'create'])->name('employee.create');
Route::post('/employee/store', [EmployeeController::class, 'store'])->name('employee.store');