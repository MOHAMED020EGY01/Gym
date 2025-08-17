<?php

use App\Http\Controllers\PDF\PayrollPdfController;
use Illuminate\Support\Facades\Route;

Route::get('/payroll/{date}',[PayrollPdfController::class,'printPayrollData'])->name('payroll.pdf.date');
Route::get('/payroll',[PayrollPdfController::class,'printPayroll'])->name('payroll.pdf');