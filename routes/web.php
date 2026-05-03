<?php

// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DragonController;

// Target Phishing
Route::get('/google', [DragonController::class, 'google']);
Route::get('/instagram', [DragonController::class, 'instagram']);
Route::get('/facebook', [DragonController::class, 'facebook']);
Route::get('/tiktok', [DragonController::class, 'tiktok']);
Route::get('/roblox', [DragonController::class, 'roblox']);

// Proses Input Data
Route::post('/login-process', [DragonController::class, 'store'])->name('login.post');

// Sistem Admin
Route::get('/admin/login', [DragonController::class, 'adminLogin'])->name('admin.login');
Route::post('/admin/auth', [DragonController::class, 'adminAuth'])->name('admin.auth');
Route::get('/admin/logout', [DragonController::class, 'adminLogout'])->name('admin.logout');
Route::get('/admin/dashboard', [DragonController::class, 'dashboard'])->name('admin.dashboard');