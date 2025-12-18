<?php

use App\Http\Controllers\Dashboard\PayController;
use Illuminate\Support\Facades\Route;

Route::get('/allPlan/{id}',[PayController::class,'allPlan'])->name('allPlan');
Route::get('/subscribeToPlan/{id}',[PayController::class,'subscribeToPlan'])->name('subscribeToPlan');
Route::post('/addStandardSubscription',[PayController::class,'addStandardSubscription'])->name('addStandardSubscription');
Route::post('/updateStandardSubscription/{subscriber}',[PayController::class,'editStandardSubscription'])->name('editStandardSubscription');


Route::get('/subscriber/plan/modal/add/{id}',[PayController::class,'addStandardSubscriptionModal'])->name('addStandardSubscriptionModal');
Route::get('/subscriber/plan/modal/edit/{subscriberId}/{id}',[PayController::class,'editStandardSubscriptionModal'])->name('editStandardSubscriptionModal');






