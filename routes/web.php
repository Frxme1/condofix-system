<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\AdminController; 
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// 1. หน้าแรก: วิ่งไปหน้า Login เสมอ
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 2. กลุ่มที่ต้อง Login
Route::middleware('auth')->group(function () {
    // โปรไฟล์
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // แจ้งซ่อม
    Route::resource('tickets', TicketController::class);
    Route::get('/my-jobs', [TicketController::class, 'jobs'])->name('tickets.jobs');
    Route::patch('/tickets/{id}/status', [TicketController::class, 'updateStatus'])->name('tickets.updateStatus');
    // หน้า Admin
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // ปิดงานแจ้งซ่อม
    Route::patch('/tickets/{id}/close', [TicketController::class, 'close'])->name('tickets.close');

    // จัดการสมาชิก (Users)
    Route::resource('admin/users', UserController::class)->names('users');

    // จัดการหมวดหมู่ (Categories)
    Route::resource('admin/categories', CategoryController::class)->names('categories');
});

// 3. เรียกไฟล์ Auth (บรรทัดนี้สำคัญมาก ห้ามหาย!)
require __DIR__.'/auth.php';