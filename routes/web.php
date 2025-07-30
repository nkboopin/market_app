<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified', 'rolemanager:user'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

Route::middleware(['auth', 'verified', 'rolemanager:admin'])->group(function () {
    Route::get('admindashboard', function () {
        return Inertia::render('admindashboard');
    })->name('admindashboard');
});

Route::middleware(['auth', 'verified', 'rolemanager:seller'])->group(function () {
    Route::get('sellerdashboard', function () {
        return Inertia::render('sellerdashboard');
    })->name('sellerdashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
