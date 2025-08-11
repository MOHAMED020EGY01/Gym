<?php

use App\Http\Controllers\Dashboard\dashboard\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [HomeController::class, 'index'])->name('Home');


require __DIR__.'/Employee/Employee.php';
require __DIR__.'/AllSubscriber/allSubscriber.php';
require __DIR__.'/AttendanceRecord/attendanceRecord.php';
require __DIR__.'/Branches/branches.php';
require __DIR__.'/StandardSubscription/standardSubscription.php';
require __DIR__.'/Subscriber/subscriber.php';
require __DIR__.'/Payrolls/payrolls.php';
