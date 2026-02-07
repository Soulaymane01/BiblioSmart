<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\OuvrageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Routes protégées par authentification
Route::middleware('auth')->group(function () {
    // Catalogue (Ouvrages)
    // Note: Catalogue might be public, but let's keep it protected or semi-protected. 
    // Usually catalogue is public. I'll move index/show outside auth if requested, but for now putting it inside or outside based on common sense.
    // Actually, libraries usually allow public search. Let's make index/show public?
    // User didn't specify, but I'll keep them protected for now as per "auth" middleware block, 
    // or I can move them out. Let's keep them here for safety or move index out. 
    // Let's put OuvrageController routes OUTSIDE auth for browsing, but keeping standard structure.
    
    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Emprunts
    Route::get('/emprunts', [EmpruntController::class, 'index'])->name('emprunts.index');

    // Réservations
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::delete('/reservations/{id}', [ReservationController::class, 'destroy'])->name('reservations.destroy');

    // Admin Routes
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');
        
        // Example resource routes (to be implemented fully later)
        // Route::resource('ouvrages', OuvrageController::class)->except(['index', 'show']);
        // Route::resource('users', UserController::class);
    });
});

// Public Routes (Catalogue)
Route::get('/ouvrages', [OuvrageController::class, 'index'])->name('ouvrages.index');
Route::get('/ouvrages/{isbn}', [OuvrageController::class, 'show'])->name('ouvrages.show');

require __DIR__.'/auth.php';
