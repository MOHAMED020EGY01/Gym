<?php

use App\Http\Controllers\Dashboard\Subscriber\LoadSubscriberController;
use App\Http\Controllers\Dashboard\Subscriber\SubscriberController;
use App\Http\Controllers\Dashboard\Subscriber\TrashedSubscriberController;
use Illuminate\Support\Facades\Route;

//* Route store index show delete update
Route::post('/branch/subscriber/store/{branche}',[SubscriberController::class,'store'])->name('subscriber.store');
Route::get('/branch/subscriber/{id}', [SubscriberController::class, 'index'])->name('subscriber.index');
Route::get('/branch/subscriber/show/{id}/{branche}', [SubscriberController::class, 'show'])->name('subscriber.show');
Route::delete('/branch/subscriber/delete/{id}', [SubscriberController::class, 'delete'])->name('subscriber.delete');
Route::patch('/branch/subscriber/update/{id}', [SubscriberController::class, 'update'])->name('subscriber.update');

//* Route Load Modal
Route::get('/subscriber/modal/create/{branche}', [LoadSubscriberController::class, 'loadModelCreate'])->name('subscriber.modal.create');
Route::get('/subscriber/modal/edit/{subscriber}', [LoadSubscriberController::class, 'loadModelEdit'])->name('subscriber.modal.edit');
Route::get('/subscriber/modal/delete/{subscriber}', [LoadSubscriberController::class, 'loadModelDelete'])->name('subscriber.modal.delete');

//* Route All Members 
Route::get('/subscriber/members', [SubscriberController::class, 'members'])->name('members.index');
Route::get('/subscriber/members/show/{id}', [SubscriberController::class, 'show'])->name('members.show');


//* Route Trash 
Route::get('/subscriber/trashed', [TrashedSubscriberController::class, 'trashed'])->name('subscriber.trashed');
Route::delete('/subscriber/trashed/forceDelete/{id}', [TrashedSubscriberController::class, 'forceDelete'])->name('subscriber.trashed.forceDelete');
Route::post('/subscriber/trashed/restore/{id}', [TrashedSubscriberController::class, 'restore'])->name('subscriber.trashed.restore');

//* Route Load Modal Trashed 
Route::get('/subscriber/trashed/modal/forceDelete/{id}', [LoadSubscriberController::class, 'loadModalForceDelete'])->name('subscriber.trash.modal.forceDelete');
Route::get('/subscriber/trashed/modal/restore/{id}', [LoadSubscriberController::class, 'loadModalRestore'])->name('subscriber.trash.modal.restore');