<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ToastController;
use App\Models\ToastLog;

Route::get('/', fn() => redirect('/toaster'));

Route::get('/toaster', function () {
    $counts = ToastLog::selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type');
    return view('toaster', compact('counts'));
})->name('toaster');

Route::get('/success',  [ToastController::class, 'success']);
Route::get('/error',    [ToastController::class, 'error']);
Route::get('/warning',  [ToastController::class, 'warning']);
Route::get('/info',     [ToastController::class, 'info']);
Route::get('/show-all', [ToastController::class, 'showAll']);
Route::post('/custom',  [ToastController::class, 'custom']);
Route::get('/history',  [ToastController::class, 'history'])->name('history');
Route::post('/history/clear', [ToastController::class, 'clearHistory'])->name('history.clear');
