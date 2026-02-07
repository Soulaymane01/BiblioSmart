<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // We can use the view v_dashboard_utilisateur created in migration if we access it via raw DB or a Model mapped to it.
        // Or we can just calculate stats here.
        // The view v_dashboard_utilisateur is keyed by id_utilisateur.
        
        $stats = DB::table('v_dashboard_utilisateur')
                   ->where('id_utilisateur', $user->id_utilisateur)
                   ->first();

        // If view is not working or not seeded with data for this user yet, fallback or handle null
        if (!$stats) {
            // Minimal fallback
            $stats = (object) [
                'emprunts_en_cours' => 0,
                'emprunts_en_retard' => 0,
                'reservations_actives' => 0,
                'penalites_non_payees' => 0,
            ];
        }

        // Recent activity
        $recentEmprunts = \App\Models\Emprunt::with('exemplaire.ouvrage')
                            ->where('id_utilisateur', $user->id_utilisateur)
                            ->orderByDesc('date_emprunt')
                            ->take(5)
                            ->get();

        return view('dashboard', compact('stats', 'recentEmprunts'));
    }
}
