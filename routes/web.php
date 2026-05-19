<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ToastController;

Route::get('/', function () {
    return redirect('/toaster');
});

Route::get('/toaster', function () {
    return view('toaster');
});

Route::get('/success', [ToastController::class, 'success']);
Route::get('/error', [ToastController::class, 'error']);
Route::get('/warning', [ToastController::class, 'warning']);
Route::get('/info', [ToastController::class, 'info']);