<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TechnicianJobController;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsTechnician;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/services', [ServiceController::class, 'index'])->name('services');
    Route::post('/services/install', [ServiceController::class, 'install'])->name('services.install');
    Route::post('/services/request', [ServiceController::class, 'store'])->name('services.request');

    Route::get('/cart', [CartController::class, 'show'])->name('cart');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->whereNumber('id')->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->whereNumber('id')->name('cart.remove');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');

    Route::get('/bills', [BillController::class, 'index'])->name('bills');
    Route::post('/bills/{bill}/gcash', [BillController::class, 'gcash'])->name('bills.gcash');

    Route::get('/history', [HistoryController::class, 'index'])->name('history');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', EnsureUserIsTechnician::class])->prefix('technician')->name('technician.')->group(function () {
    Route::get('/', [TechnicianJobController::class, 'index'])->name('jobs');
    Route::post('/jobs/{serviceRequest}/status', [TechnicianJobController::class, 'status'])->name('jobs.status');
    Route::post('/jobs/{serviceRequest}/harvest', [TechnicianJobController::class, 'harvest'])->name('jobs.harvest');
});

Route::middleware(['auth', EnsureUserIsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/products', [Admin\ProductController::class, 'index'])->name('products');
    Route::post('/products/{id}/toggle', [Admin\ProductController::class, 'toggle'])->whereNumber('id')->name('products.toggle');

    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders');
    Route::post('/orders/{order}', [Admin\OrderController::class, 'update'])->name('orders.update');

    Route::get('/repairs', [Admin\RequestController::class, 'repairs'])->name('repairs');
    Route::get('/pisowifi', [Admin\RequestController::class, 'pisowifi'])->name('pisowifi');
    Route::post('/requests/{serviceRequest}', [Admin\RequestController::class, 'update'])->name('requests.update');
    Route::post('/requests/{serviceRequest}/harvest', [Admin\RequestController::class, 'harvest'])->name('requests.harvest');

    Route::get('/billing', [Admin\BillingController::class, 'index'])->name('billing');
    Route::post('/billing/{bill}/cash', [Admin\BillingController::class, 'cash'])->name('billing.cash');
    Route::post('/subscriptions/{subscription}/status', [Admin\BillingController::class, 'subscriptionStatus'])->name('subscriptions.status');

    Route::get('/payments', [Admin\BillingController::class, 'payments'])->name('payments');
    Route::post('/payments/{payment}/approve', [Admin\BillingController::class, 'approve'])->name('payments.approve');
    Route::post('/payments/{payment}/reject', [Admin\BillingController::class, 'reject'])->name('payments.reject');

    Route::get('/technicians', [Admin\TechnicianController::class, 'index'])->name('technicians');
    Route::post('/technicians', [Admin\TechnicianController::class, 'store'])->name('technicians.store');
    Route::post('/technicians/{user}/remove', [Admin\TechnicianController::class, 'destroy'])->name('technicians.remove');

    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports');
    Route::get('/reports/export', [Admin\ReportController::class, 'export'])->name('reports.export');
});

// Called once a day by a free web-cron service (cron-job.org). Needs CRON_TOKEN in .env.
Route::get('/cron/{token}', function (string $token) {
    abort_unless(env('CRON_TOKEN') && hash_equals(env('CRON_TOKEN'), $token), 404);
    Artisan::call('bills:mark-overdue');
    Artisan::call('bills:generate');
    return 'ok';
});