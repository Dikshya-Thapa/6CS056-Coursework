<?php

use App\Http\Controllers\Admin\CollectorController;
use App\Http\Controllers\Admin\RateController;
use App\Http\Controllers\Admin\ScrapCategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(
        auth()->check() ? 'dashboard' : 'login'
    );
});

// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');

});

// Authenticated routes
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Admin routes
    Route::middleware('role:admin')->group(function () {

        Route::view('/admin/dashboard', 'dashboard')
            ->name('admin.dashboard');

        // Collector management
        Route::get('/admin/collectors', [
            CollectorController::class,
            'index'
        ])->name('admin.collectors.index');

        Route::patch('/admin/collectors/{collector}/status', [
            CollectorController::class,
            'updateStatus'
        ])->name('admin.collectors.updateStatus');

        // Scrap category and rate management
        Route::prefix('admin')->name('admin.')->group(function () {

            Route::resource(
                'scrap-categories',
                ScrapCategoryController::class
            )->except(['show']);

            Route::resource(
                'rates',
                RateController::class
            )->except(['show']);

        });

    });

    // Household routes
    Route::middleware('role:household')->group(function () {

        Route::view('/household/dashboard', 'dashboard')
            ->name('household.dashboard');

    });

    // Collector routes
    Route::middleware('role:collector')->group(function () {

        Route::view(
            '/collector/approval',
            'collector.approval'
        )->name('collector.approval');

        Route::middleware('collector.approved')->group(function () {

            Route::view('/collector/dashboard', 'dashboard')
                ->name('collector.dashboard');

        });

    });

});