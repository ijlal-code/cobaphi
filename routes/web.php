<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DragonController;


Route::get('/', [DragonController::class, 'index']);
Route::post('/login-process', [DragonController::class, 'store'])->name('login.post');
Route::get('/admin/dashboard', [DragonController::class, 'dashboard']);