<?php

use App\Http\Controllers\Dashboard\Subscriber;
use Illuminate\Support\Facades\Route;


Route::post('/branch/subscriber/store/{branche}',[Subscriber::class,'store'])->name('subscriber.store');
Route::get('/branch/subscriber/{id}', [Subscriber::class, 'index'])->name('subscriber');
Route::get('/branch/subscriber/show/{id}/{branche}', [Subscriber::class, 'show'])->name('subscriber.show');
Route::delete('/branch/subscriber/delete/{id}', [Subscriber::class, 'delete'])->name('subscriber.delete');
Route::put('/branch/subscriber/update/{id}', [Subscriber::class, 'update'])->name('subscriber.update');
Route::get('/subscriber/all', [Subscriber::class, 'allMembers'])->name('MembersAll');