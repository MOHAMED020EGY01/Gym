<?php

use App\Http\Controllers\Dashboard\StandardSubscription\LoadModalStandardSubscriptionController;
use App\Http\Controllers\Dashboard\StandardSubscription\StandardSubscriptionController;
use App\Http\Controllers\Dashboard\StandardSubscription\TrashedStandardSubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/standardSubscription/show', [StandardSubscriptionController::class, 'index'])->name('standardSubscription.index');
Route::post('/standardSubscription',[StandardSubscriptionController::class,'store'])->name('standardSubscription.store');
Route::delete('/standardSubscription/{id}',[StandardSubscriptionController::class,'destroy'])->name('standardSubscription.destroy');
Route::patch('/standardSubscription/update/{id}',[StandardSubscriptionController::class,'update'])->name('standardSubscription.update');


//* Load Modal Create edit delete
Route::get('/standardSubscription/modal/create/',[LoadModalStandardSubscriptionController::class,'loadModalCreate'])->name('standardSubscription.modal.create');
Route::get('/standardSubscription/modal/edit/{id}',[LoadModalStandardSubscriptionController::class,'loadModalEdit'])->name('standardSubscription.modal.edit');
Route::get('/standardSubscription/modal/delete/{id}',[LoadModalStandardSubscriptionController::class,'loadModalDelete'])->name('standardSubscription.modal.delete');

//* Trashed Routes
Route::get('/standardSubscription/trashed',[TrashedStandardSubscriptionController::class,'trashed'])->name('StandardSubscription.trashed');
Route::delete('/standardSubscription/trashed/forceDelete/{id}',[TrashedStandardSubscriptionController::class,'forceDelete'])->name('standardSubscription.trashed.forceDelete');
Route::post('/standardSubscription/trashed/restore/{id}',[TrashedStandardSubscriptionController::class,'restore'])->name('standardSubscription.trashed.restore');

//* Load Modal Trashed forceDelete or Restore
Route::get('/standardSubscription/trashed/modal/forceDelete/{id}',[LoadModalStandardSubscriptionController::class,'loadTrashedModalForceDelete'])->name('standardSubscription.trash.modal.forceDelete');
Route::get('/standardSubscription/trashed/modal/restore/{id}',[LoadModalStandardSubscriptionController::class,'loadTrashedModalRestored'])->name('standardSubscription.trash.modal.restore');