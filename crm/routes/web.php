<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredCompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;

Route::get('/', fn() => inertia('Index'))->name('index');
Route::middleware('guest')->group( function (){
    Route::post('/register', [CompanyController::class, 'store'])->name('company.register');
});
