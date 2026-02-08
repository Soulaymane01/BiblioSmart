<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\OuvrageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

// Dashboard
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('member.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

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

    // dashboard
    Route::get('/member/dashboard', [DashboardController::class, 'index'])->name('member.dashboard');

    // Emprunts
    Route::get('/member/emprunts', [EmpruntController::class, 'index'])->name('member.emprunts.index');

    // Réservations
    Route::get('/member/reservations', [ReservationController::class, 'index'])->name('member.reservations.index');
    Route::post('/member/reservations', [ReservationController::class, 'store'])->name('member.reservations.store');
    Route::delete('/member/reservations/{id}', [ReservationController::class, 'destroy'])->name('member.reservations.destroy');

    // Admin Routes
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        
        // Ouvrages (Books)
        Route::resource('ouvrages', \App\Http\Controllers\Admin\OuvrageController::class);
        
        // Reservations
        Route::resource('reservations', \App\Http\Controllers\Admin\ReservationController::class)->except(['create', 'store']);
        
        // Emprunts (Loans)
        Route::resource('emprunts', \App\Http\Controllers\Admin\EmpruntController::class);
        Route::post('emprunts/{id}/return', [\App\Http\Controllers\Admin\EmpruntController::class, 'returnBook'])->name('emprunts.return');
        
        // Utilisateurs (Users)
        Route::resource('utilisateurs', \App\Http\Controllers\Admin\UtilisateurController::class);
        
        // Succursales (Branches)
        Route::resource('succursales', \App\Http\Controllers\Admin\SuccursaleController::class);
        
        // Penalites (Penalties)
        Route::resource('penalites', \App\Http\Controllers\Admin\PenaliteController::class)->except(['edit', 'update']);
        Route::post('penalites/{id}/pay', [\App\Http\Controllers\Admin\PenaliteController::class, 'markAsPaid'])->name('penalites.pay');
    });
});

// Public Routes (Catalogue)
Route::get('/ouvrages', [OuvrageController::class, 'index'])->name('ouvrages.index');
Route::get('/ouvrages/{isbn}', [OuvrageController::class, 'show'])->name('ouvrages.show');

require __DIR__.'/auth.php';
