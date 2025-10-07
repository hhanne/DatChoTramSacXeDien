<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DatChoController;
use App\Http\Controllers\UserController;

// 🔐 Đăng nhập / Đăng ký / Đăng xuất
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 👤 Khu vực USER (người dùng thường)
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [DatChoController::class, 'index'])->name('home');
    Route::get('/datcho', [DatChoController::class, 'datChoForm'])->name('dat.cho.form');
    Route::post('/datcho', [DatChoController::class, 'datCho'])->name('datcho');
    Route::get('/lichsu', [DatChoController::class, 'lichSu'])->name('lichsu');
    Route::get('/thongtin', [UserController::class, 'profile'])->name('user.profile');
});

// 👑 Khu vực ADMIN
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth');
