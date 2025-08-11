<?php

use App\Http\Controllers\Dashboard\ShowAllController;
use App\Http\Controllers\Dashboard\StandardSubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/StandardSubscription/show', [StandardSubscriptionController::class, 'index'])->name('StandardSubscription.index');
Route::delete('/StandardSubscription/{id}',[StandardSubscriptionController::class,'destroy'])->name('StandardSubscription.destroy');
Route::put('/StandardSubscription/update/{id}',[StandardSubscriptionController::class,'update'])->name('StandardSubscription.update');
Route::get('/MembersAll',[ShowAllController::class,'index'])->name('MembersAll');