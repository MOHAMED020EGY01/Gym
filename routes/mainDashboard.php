<?php

use App\Http\Controllers\Dashboard\dashboard\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [HomeController::class, 'index'])->name('Home');
Route::get('/trashed/dashboard', [HomeController::class, 'trashed'])->name('trashed.dashboard');

require __DIR__.'/dashboard/standardSubscription.php';
require __DIR__.'/dashboard/attendanceRecord.php';
require __DIR__.'/dashboard/branches.php';
require __DIR__.'/dashboard/pay.php';
require __DIR__.'/dashboard/subscriber.php';
require __DIR__.'/dashboard/roles.php';

Route::group([
    'middleware' => ['password.confirm']
],function(){
    require __DIR__.'/dashboard/Employee.php';
    require __DIR__.'/dashboard/payrolls.php';
    require __DIR__.'/dashboard/setting.php';
});