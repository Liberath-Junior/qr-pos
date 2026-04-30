<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Guest\SessionController;

// ---------- Authentication ----------
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ---------- Dashboard placeholders (authenticated only) ----------
Route::middleware(['auth', 'set.tenant'])->group(function () {

    // Dashboards
    Route::view('/admin/dashboard', 'admin.dashboard')->name('admin.dashboard');
    Route::view('/manager/dashboard', 'manager.dashboard')->name('manager.dashboard');
    Route::view('/waiter/dashboard', 'waiter.dashboard')->name('waiter.dashboard');
    Route::view('/accountant/dashboard', 'accountant.dashboard')->name('accountant.dashboard');

    // System Admin
    Route::middleware('role:system_admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/restaurants/create', [Admin\RestaurantController::class, 'create'])->name('restaurants.create');
        Route::post('/restaurants', [Admin\RestaurantController::class, 'store'])->name('restaurants.store');
    });

    // Manager
    Route::middleware('role:manager')->prefix('manager')->name('manager.')->group(function () {
        Route::resource('tables', \App\Http\Controllers\Manager\TableController::class)->except(['show']);
        Route::get('tables/{table}/qr', [\App\Http\Controllers\Manager\TableController::class, 'showQr'])->name('tables.qr');
        Route::resource('categories', \App\Http\Controllers\Manager\CategoryController::class)->except(['show']);
        Route::resource('menu-items', \App\Http\Controllers\Manager\MenuItemController::class)->except(['show']);
        Route::patch('menu-items/{menuItem}/toggle-availability', [\App\Http\Controllers\Manager\MenuItemController::class, 'toggleAvailability'])->name('menu-items.toggle-availability');
    });

    // Guest entry (signed URL from QR code)
    Route::middleware('signed')->group(function () {
        Route::get('/guest/start/{table}', [\App\Http\Controllers\Guest\SessionController::class, 'showNameForm'])
            ->name('guest.start');
    });

// POST – protected by CSRF, no signature needed
    Route::post('/guest/start/{table}', [\App\Http\Controllers\Guest\SessionController::class, 'createSession'])
        ->name('guest.store');


    // Waiter, Accountant etc. will go here later
});

