<?php

use App\Http\Controllers\Dashboard\PayController;
use App\Http\Controllers\Dashboard\StandardSubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/allPlan/{id}',[PayController::class,'allPlan'])->name('allPlan');
Route::get('/subscribeToPlan/{id}',[PayController::class,'subscribeToPlan'])->name('subscribeToPlan');
Route::post('/addStandardSubscription',[PayController::class,'addStandardSubscription'])->name('addStandardSubscription');
Route::post('/updateStandardSubscription/{subscriber}',[PayController::class,'editStandardSubscription'])->name('editStandardSubscription');
Route::post('/StandardSubscription',[StandardSubscriptionController::class,'store'])->name('StandardSubscription.store');