
<?php

use App\Http\Controllers\Dashboard\PayrollController;
use Illuminate\Support\Facades\Route;

Route::get('/payrolls', [PayrollController::class, 'index'])->name('payrolls.index');
Route::get('/payrolls/{date}', [PayrollController::class, 'show'])->name('payrolls.show');
Route::post('/payrolls/{employee_id}/store', [PayrollController::class, 'store'])->name('payrolls.store');
