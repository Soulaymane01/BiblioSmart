<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Ouvrage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservations = Reservation::with(['ouvrage'])
                                   ->where('id_utilisateur', Auth::id())
                                   ->orderByDesc('date_reservation')
                                   ->get();

        return view('member.reservations.index', compact('reservations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'isbn' => 'required|exists:ouvrage,isbn',
            'id_succursale' => 'nullable|exists:succursale,id_succursale',
        ]);

        // Logic to create reservation
        // Check if user already has reservation for this book
        // Check availability logic etc.

        Reservation::create([
            'id_utilisateur' => Auth::id(),
            'isbn' => $request->isbn,
            'date_reservation' => now(),
            'date_expiration' => now()->addDays(7), // Example expiration
            'statut' => 'en_attente',
            'id_succursale_retrait' => $request->id_succursale, // Optional
        ]);

        return back()->with('success', 'Réservation effectuée avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reservation = Reservation::where('id_utilisateur', Auth::id())->findOrFail($id);
        $reservation->update(['statut' => 'annulee']);
        
        return back()->with('success', 'Réservation annulée.');
    }
}
