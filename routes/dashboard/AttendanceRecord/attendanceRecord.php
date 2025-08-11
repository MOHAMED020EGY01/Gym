<?php

use App\Http\Controllers\Dashboard\AttendanceRecordController;
use Illuminate\Support\Facades\Route;

Route::get('/attendanceRecord',[AttendanceRecordController::class,'index'])->name('attendanceRecord');
Route::any('/recordSearch',[AttendanceRecordController::class,'recordSearch'])->name('recordSearch');
Route::any('/createRecord', [AttendanceRecordController::class, 'createRecord'])->name('createRecord');