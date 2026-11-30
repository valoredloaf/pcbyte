<?php

use Illuminate\Support\Facades\Route;

// UI only for now. Replace the closures with controllers when the database is ready.

Route::view('/', 'home')->name('home');
Route::view('/services', 'services')->name('services');
Route::view('/history', 'history')->name('history');
Route::view('/dashboard', 'dashboard')->name('dashboard');

Route::post('/services/install', function () {
    return back()->with('status', 'Tier selected. Installation request saved (demo).');
})->name('services.install');

Route::post('/services/request', function () {
    return back()->with('status', 'Request submitted (demo).');
})->name('services.request');