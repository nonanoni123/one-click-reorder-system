<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MarkNotificationsAsReadController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReorderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Auth routes (unauthenticated)
Route::get('/login', [AuthController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'store'])->name('login.store')->middleware('guest');
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard')->middleware('can:view-dashboard');

    Route::middleware('can:manage-inventory')->group(function () {
        Route::get('/products/{product}/reorder', ReorderController::class)->name('products.reorder');
        Route::get('/reorders', [ReorderController::class, 'index'])->name('reorders.index');
        Route::patch('/reorders/{reorderHistory}/confirm', [ReorderController::class, 'confirm'])->name('reorders.confirm');
    });

    Route::post('/notifications/mark-read', MarkNotificationsAsReadController::class)->name('notifications.markRead');

    Route::middleware('can:manage-inventory')->group(function () {
        Route::resource('suppliers', SupplierController::class)->except('show');
        Route::resource('products', ProductController::class)->except('show');
    });

    Route::middleware('can:record-sales')->group(function () {
        Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
        Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
        Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
    });

    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index')
        ->middleware('can:view-reports');

    Route::get('/reports/export', [ReportController::class, 'export'])
        ->name('reports.export')
        ->middleware('can:view-reports');

    Route::get('/reports/pdf', [ReportController::class, 'pdf'])
        ->name('reports.pdf')
        ->middleware('can:view-reports');

    Route::resource('users', UserController::class)->except('show')
        ->middleware('can:manage-users');
});
