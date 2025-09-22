<?php

use App\Http\Controllers\CompanyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredCompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;

Route::middleware('guest')->group( function (){
    Route::inertia('/register', 'Register')->name('register');
    Route::inertia('/login', 'Login')->name('login');
    Route::post('/register', [CompanyController::class, 'store'])->name('company.register');
    Route::post('/login', [CompanyController::class, 'login'])->name('company.login');
});

Route::middleware('auth')->group( function (){
    Route::get('/logout', [CompanyController::class, 'logout'])->name('company.logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('employee', EmployeeController::class);
});
