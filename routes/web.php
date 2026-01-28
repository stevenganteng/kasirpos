<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Barcode Routes (public for printing purposes)
Route::get('/barcode/product/{id}', [BarcodeController::class, 'show'])->name('barcode.product');
Route::get('/barcode/{barcode}', [BarcodeController::class, 'generate'])->name('barcode.generate');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Transaction (Cashier) - accessible by leader_kasir and kasir
    Route::middleware('role:leader_kasir,kasir')->group(function () {
        Route::get('/transaction', [TransactionController::class, 'index'])->name('transaction.index');
        Route::post('/transaction/scan', [TransactionController::class, 'scanProduct'])->name('transaction.scan');
        Route::post('/transaction', [TransactionController::class, 'store'])->name('transaction.store');
        Route::post('/transaction/cancel-item', [TransactionController::class, 'cancelItem'])->name('transaction.cancel-item');
        Route::get('/transaction/{id}/print', [TransactionController::class, 'print'])->name('transaction.print');
        Route::get('/transaction/{id}/print-58mm', [TransactionController::class, 'print58mm'])->name('transaction.print58mm');
        Route::get('/transaction/{id}/print-80mm', [TransactionController::class, 'print80mm'])->name('transaction.print80mm');
    });

    // Report - accessible by superadmin, admin, and manajer
    Route::middleware('role:superadmin,admin,manajer')->group(function () {
        Route::get('/report', [ReportController::class, 'index'])->name('report.index');
    });

    // Category - accessible by superadmin and admin
    Route::middleware('role:superadmin,admin')->group(function () {
        Route::resource('category', CategoryController::class);
    });

    // Product - accessible by superadmin and admin
    Route::middleware('role:superadmin,admin')->group(function () {
        Route::resource('product', ProductController::class);
        Route::get('/barcode/product/{id}/print-58mm', [BarcodeController::class, 'print58mm'])->name('barcode.print58mm');
        Route::get('/barcode/product/{id}/print-80mm', [BarcodeController::class, 'print80mm'])->name('barcode.print80mm');
    });

    // User - accessible by superadmin and admin
    Route::middleware('role:superadmin,admin')->group(function () {
        Route::resource('user', UserController::class);
    });

    // Setting - accessible by superadmin and admin
    Route::middleware('role:superadmin,admin')->group(function () {
        Route::get('/setting', [SettingController::class, 'index'])->name('setting.index');
        Route::post('/setting', [SettingController::class, 'update'])->name('setting.update');
    });

    // Backup Database - accessible only by superadmin
    Route::middleware('role:superadmin')->group(function () {
        Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
        Route::get('/backup/download', [BackupController::class, 'download'])->name('backup.download');
    });

    // Permission Management - accessible by superadmin and admin
    Route::middleware('role:superadmin,admin')->group(function () {
        Route::get('/permission', [PermissionController::class, 'index'])->name('permission.index');
        Route::post('/permission/sync', [PermissionController::class, 'sync'])->name('permission.sync');
        Route::post('/permission/role/{role}', [PermissionController::class, 'updateRolePermissions'])->name('permission.update-role');
    });

    // Profile / PIN - dapat diakses semua user yang login
    Route::get('/profile/pin', [UserController::class, 'editPin'])->name('profile.pin.edit');
    Route::post('/profile/pin', [UserController::class, 'updatePin'])->name('profile.pin.update');
});
