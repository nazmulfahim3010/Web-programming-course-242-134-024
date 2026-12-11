<?php

use App\Http\Controllers\ApiTokenController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CropController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\HarvestController;
use App\Http\Controllers\PlotController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:10,1');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    // slows down password guessing: 10 attempts per minute per IP
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('plots', PlotController::class);
    Route::resource('crops', CropController::class);
    Route::resource('expenses', ExpenseController::class)->except('show');
    Route::resource('harvests', HarvestController::class)->except('show');
    Route::get('/tokens', [ApiTokenController::class, 'index'])->name('tokens.index');
    Route::post('/tokens', [ApiTokenController::class, 'store'])->name('tokens.store');
    Route::delete('/tokens/{token}', [ApiTokenController::class, 'destroy'])->name('tokens.destroy');

    Route::get('/reports/season', [ReportController::class, 'season'])->name('reports.season');

    Route::prefix('export')->name('export.')->group(function () {
        Route::get('/expenses.csv', [ExportController::class, 'expenses'])->name('expenses');
        Route::get('/harvests.csv', [ExportController::class, 'harvests'])->name('harvests');
        Route::get('/season-report.csv', [ExportController::class, 'report'])->name('report');
    });
});
