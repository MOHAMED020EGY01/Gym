<?php

use App\Http\Controllers\Dashboard\BrancheController;
use Illuminate\Support\Facades\Route;

Route::get('/branches', [BrancheController::class, 'index'])->name('branches');
Route::post('/dashboard/store',[BrancheController::class,'store'])->name('branches.store');