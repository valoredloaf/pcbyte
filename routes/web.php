<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::view('/history', 'history')->name('history');
Route::view('/dashboard', 'dashboard')->name('dashboard');
Route::post('/services/install', [ServiceController::class, 'install'])->name('services.install');
Route::post('/services/request', [ServiceController::class, 'store'])->name('services.request');