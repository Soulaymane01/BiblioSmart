<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Emprunt;
use App\Models\Reservation;
use App\Models\Ouvrage;
use App\Models\Utilisateur;
use App\Models\Succursale;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Global Stats
        $stats = [
            'total_users' => Utilisateur::count(),
            'total_books' => Ouvrage::count(),
            'total_loans_active' => Emprunt::whereNull('date_retour_effective')->count(),
            'total_reservations_pending' => Reservation::where('statut', 'en_attente')->count(),
            'total_overdue' => Emprunt::whereNull('date_retour_effective')
                                      ->where('date_retour_prevue', '<', now())
                                      ->count(),
        ];

        // Recent Activity
        $recentLoans = Emprunt::with(['utilisateur', 'exemplaire.ouvrage'])
                              ->orderByDesc('date_emprunt')
                              ->take(5)
                              ->get();

        $recentReservations = Reservation::with(['utilisateur', 'ouvrage'])
                                         ->orderByDesc('date_reservation')
                                         ->take(5)
                                         ->get();

        return view('admin.dashboard', compact('stats', 'recentLoans', 'recentReservations'));
    }
}
