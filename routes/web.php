<?php

use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::redirect('/', '/dashboard');
Route::post('/set-locale', function () {
    session(['locale' => request('locale')]);
    return back();
})->name('set.locale');
Route::view('unauthorized', 'error/unauthorized')->name('unauthorized');
Route::group(
    [
        'middleware' => ['auth','checkActive','lastActive','setLocale']
    ],
    function () {
        require __DIR__ . '/PDF/pdf.php';
        require __DIR__ . '/mainDashboard.php';
    }
);
