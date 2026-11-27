<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Route;

// ===== Halaman publik =====
Route::get('/', function () {
    return view('page.home');
});

Route::get('/profile', function () {
    return redirect('/mahasiswa');
});

Route::get('/project', function () {
    return view('page.project');
});

Route::get('/about', function () {
    return view('page.about');
});

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

// ===== Login / Logout =====
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'actionLogin'])->name('login.action');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ===== Admin: kelola data perangkat (CRUD) - wajib login sebagai admin =====
Route::middleware(['auth', IsAdmin::class])->group(function () {
    Route::view('/admin/dashboard', 'admin.dashboard')->name('admin.dashboard');

    // Data Users
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users-list', [UserController::class, 'list'])->name('admin.users.list');
    Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::put('/admin/users/{user}', [UserController::class, 'update'])->whereNumber('user')->name('admin.users.update');
    Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->whereNumber('user')->name('admin.users.destroy');

    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/projects', [AdminController::class, 'index']);
    Route::get('/admin/export-pdf', [AdminController::class, 'exportPdf'])->name('admin.export');
    Route::get('/admin/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/admin', [AdminController::class, 'store'])->name('admin.store');
    Route::get('/admin/{perangkat}/edit', [AdminController::class, 'edit'])->whereNumber('perangkat')->name('admin.edit');
    Route::put('/admin/{perangkat}', [AdminController::class, 'update'])->whereNumber('perangkat')->name('admin.update');
    Route::delete('/admin/{perangkat}', [AdminController::class, 'destroy'])->whereNumber('perangkat')->name('admin.destroy');
});
