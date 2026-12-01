<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

// Visitors who are not logged in
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logged-in customers
Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/services', [ServiceController::class, 'index'])->name('services');
    Route::view('/history', 'history')->name('history');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::post('/services/install', function () {
        return back()->with('status', 'Tier selected. Installation request saved (demo).');
    })->name('services.install');

    Route::post('/services/request', function () {
        return back()->with('status', 'Request submitted (demo).');
    })->name('services.request');
});

// Admin only
Route::middleware(['auth', EnsureUserIsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'admin.dashboard')->name('dashboard');
    Route::view('/products', 'admin.page', ['title' => 'Products'])->name('products');
    Route::view('/orders', 'admin.page', ['title' => 'Orders'])->name('orders');
    Route::view('/repairs', 'admin.page', ['title' => 'Repairs'])->name('repairs');
    Route::view('/pisowifi', 'admin.page', ['title' => 'PisoWiFi'])->name('pisowifi');
    Route::view('/billing', 'admin.page', ['title' => 'Billing'])->name('billing');
    Route::view('/payments', 'admin.page', ['title' => 'Payments'])->name('payments');
    Route::view('/technicians', 'admin.page', ['title' => 'Technicians'])->name('technicians');
    Route::view('/reports', 'admin.page', ['title' => 'Reports'])->name('reports');
});