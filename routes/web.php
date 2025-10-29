<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ProfileController;

// Authentication Routes
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes (Require Authentication)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile Routes
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::post('/update', [ProfileController::class, 'update'])->name('update');
        Route::post('/change-password', [ProfileController::class, 'changePassword'])->name('change-password');
    });
    
    // Attendance Routes
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::post('/clock-in', [AttendanceController::class, 'clockIn'])->name('clock-in');
        Route::post('/clock-out', [AttendanceController::class, 'clockOut'])->name('clock-out');
        Route::get('/logs', [AttendanceController::class, 'logs'])->name('logs');
        Route::get('/analytics', [AttendanceController::class, 'analytics'])->name('analytics');
    });
    
    // Leave Routes
    Route::prefix('leaves')->name('leaves.')->group(function () {
        Route::get('/', [LeaveController::class, 'index'])->name('index');
        Route::post('/apply', [LeaveController::class, 'apply'])->name('apply');
        Route::get('/analytics', [LeaveController::class, 'analytics'])->name('analytics');
        
        // Admin only - leave approval
        Route::middleware(['admin'])->group(function () {
            Route::get('/pending', [LeaveController::class, 'pending'])->name('pending');
            Route::post('/{leave}/approve', [LeaveController::class, 'approve'])->name('approve');
            Route::post('/{leave}/reject', [LeaveController::class, 'reject'])->name('reject');
        });
    });
    
    // Employee Routes (Admin Only)
    Route::middleware(['admin'])->prefix('employees')->name('employees.')->group(function () {
        Route::get('/', [EmployeeController::class, 'index'])->name('index');
        Route::get('/create', [EmployeeController::class, 'create'])->name('create');
        Route::post('/', [EmployeeController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [EmployeeController::class, 'edit'])->name('edit');
        Route::put('/{user}', [EmployeeController::class, 'update'])->name('update');
        Route::delete('/{user}', [EmployeeController::class, 'destroy'])->name('destroy');
    });
    
    // Payroll Routes
    Route::prefix('payroll')->name('payroll.')->group(function () {
        Route::get('/', [PayrollController::class, 'index'])->name('index');
        Route::get('/my-payslips', [PayrollController::class, 'myPayslips'])->name('my-payslips');
        Route::get('/{payroll}/view', [PayrollController::class, 'view'])->name('view');
        Route::get('/{payroll}/download', [PayrollController::class, 'download'])->name('download');
        
        // Admin only
        Route::middleware(['admin'])->group(function () {
            Route::get('/generate', [PayrollController::class, 'generateForm'])->name('generate');
            Route::post('/generate', [PayrollController::class, 'generate'])->name('generate.post');
            Route::get('/salary-structures', [PayrollController::class, 'salaryStructures'])->name('salary-structures');
            Route::post('/salary-structures', [PayrollController::class, 'storeSalaryStructure'])->name('salary-structures.store');
            Route::get('/salary-structures/{salaryStructure}/edit', [PayrollController::class, 'editSalaryStructure'])->name('salary-structures.edit');
            Route::put('/salary-structures/{salaryStructure}', [PayrollController::class, 'updateSalaryStructure'])->name('salary-structures.update');
            Route::get('/settings', [PayrollController::class, 'settings'])->name('settings');
            Route::post('/settings', [PayrollController::class, 'updateSettings'])->name('settings.update');
        });
    });
    
    // Document Routes
    Route::prefix('documents')->name('documents.')->group(function () {
        Route::get('/', [DocumentController::class, 'index'])->name('index');
        Route::post('/upload', [DocumentController::class, 'upload'])->name('upload');
        Route::get('/{document}/download', [DocumentController::class, 'download'])->name('download');
        Route::delete('/{document}', [DocumentController::class, 'destroy'])->name('destroy');
        
        // Admin only
        Route::middleware(['admin'])->group(function () {
            Route::get('/all', [DocumentController::class, 'all'])->name('all');
        });
    });
});
