<?php

use App\Http\Controllers\Dashboard\Subscriber;
use Illuminate\Support\Facades\Route;

Route::post('/subscriber/store/{branche}',[Subscriber::class,'store'])->name('subscriber.store');
Route::get('/subscriber/{id}', [Subscriber::class, 'index'])->name('subscriber');
Route::get('/subscriber/show/{id}/{branche}', [Subscriber::class, 'show'])->name('subscriber.show');
Route::delete('/subscriber/delete/{id}', [Subscriber::class, 'delete'])->name('subscriber.delete');
Route::put('/subscriber/update/{id}', [Subscriber::class, 'update'])->name('subscriber.update');