<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\SettingController;

Route::get('setting',[SettingController::class,'index'])->name('setting');