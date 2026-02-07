<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Ouvrage;
use App\Models\Utilisateur;
use App\Models\Succursale;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    /**
     * Display a listing of reservations.
     */
    public function index(Request $request)
    {
        $query = Reservation::with(['utilisateur', 'ouvrage', 'succursaleRetrait']);

        // Filter by status
        if ($request->has('statut') && $request->statut !== 'all') {
            $query->where('statut', $request->statut);
        }

        // Search by user name or book title
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('utilisateur', function($q2) use ($search) {
                    $q2->where('nom', 'like', "%{$search}%")
                       ->orWhere('prenom', 'like', "%{$search}%");
                })->orWhereHas('ouvrage', function($q2) use ($search) {
                    $q2->where('titre', 'like', "%{$search}%");
                });
            });
        }

        $reservations = $query->orderByDesc('date_reservation')->paginate(15);

        // Stats for filters
        $stats = [
            'total' => Reservation::count(),
            'en_attente' => Reservation::where('statut', 'en_attente')->count(),
            'terminee' => Reservation::where('statut', 'terminee')->count(),
            'annulee' => Reservation::where('statut', 'annulee')->count(),
        ];

        return view('admin.reservations.index', compact('reservations', 'stats'));
    }

    /**
     * Display the specified reservation.
     */
    public function show(string $id)
    {
        $reservation = Reservation::with(['utilisateur', 'ouvrage.auteurs', 'succursaleRetrait'])
                                  ->findOrFail($id);
        
        return view('admin.reservations.show', compact('reservation'));
    }

    /**
     * Show the form for editing the specified reservation.
     */
    public function edit(string $id)
    {
        $reservation = Reservation::with(['utilisateur', 'ouvrage'])->findOrFail($id);
        $succursales = Succursale::orderBy('nom')->get();
        
        return view('admin.reservations.edit', compact('reservation', 'succursales'));
    }

    /**
     * Update the specified reservation.
     */
    public function update(Request $request, string $id)
    {
        $reservation = Reservation::findOrFail($id);

        $request->validate([
            'statut' => 'required|in:en_attente,terminee,annulee',
            'notes' => 'nullable|string',
        ]);

        $reservation->update([
            'statut' => $request->statut,
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.reservations.index')
                         ->with('success', 'Réservation mise à jour avec succès.');
    }

    /**
     * Remove the specified reservation.
     */
    public function destroy(string $id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();

        return redirect()->route('admin.reservations.index')
                         ->with('success', 'Réservation supprimée.');
    }
}
