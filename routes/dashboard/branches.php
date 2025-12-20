<?php

use App\Http\Controllers\Dashboard\Branche\BrancheController;
use App\Http\Controllers\Dashboard\Branche\LoadModalBrancheController;
use App\Http\Controllers\Dashboard\Branche\TrashedBrancheController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard/branches', [BrancheController::class, 'index'])->name('branches');
Route::post('/dashboard/branches/store',[BrancheController::class,'store'])->name('branches.store');
Route::delete('/dashboard/branches/{branche}', [BrancheController::class, 'destroy'])->name('branches.destroy');
Route::put('/dashboard/branches/{branche}', [BrancheController::class, 'update'])->name('branches.update');

//* Load Modal Create  Delete
Route::get('/dashboard/modal/branches/create', [LoadModalBrancheController::class, 'loadModalCreate'])->name('branches.modal.create');
Route::get('/dashboard/modal/branches/delete/{id}', [LoadModalBrancheController::class, 'loadModalDelete'])->name('branches.modal.delete');
Route::get('/dashboard/modal/branches/edit/{id}', [LoadModalBrancheController::class, 'loadModalEdit'])->name('branches.modal.edit');

//* Trashed Branches
Route::get('/dashboard/branches/trashed',[TrashedBrancheController::class,'index'])->name('branches.trashed');
Route::post('/dashboard/branches/trashed/restored/{id}',[TrashedBrancheController::class,'restored'])->name('branches.trashed.restored');
Route::delete('/dashboard/branches/trashed/forceDelete/{id}',[TrashedBrancheController::class,'forceDelete'])->name('branches.trashed.forceDelete');

//* Load Modal Restored  ForceDelete
Route::get('/dashboard/modal/branches/trashed/restored/{id}', [LoadModalBrancheController::class, 'loadTrashedModalRestored'])->name('branches.modal.trashed.restored');
Route::get('/dashboard/modal/branches/trashed/forceDelete/{id}', [LoadModalBrancheController::class, 'loadTrashedModalForceDelete'])->name('branches.modal.trashed.forceDelete');
