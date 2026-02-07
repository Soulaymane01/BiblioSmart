<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penalite;
use App\Models\Emprunt;
use App\Models\Utilisateur;
use Illuminate\Http\Request;

class PenaliteController extends Controller
{
    /**
     * Display a listing of penalties.
     */
    public function index(Request $request)
    {
        $query = Penalite::with(['emprunt.utilisateur', 'emprunt.exemplaire.ouvrage']);

        // Filter by payment status
        if ($request->has('statut')) {
            if ($request->statut === 'paye') {
                $query->where('statut_paiement', 'paye');
            } elseif ($request->statut === 'non_paye') {
                $query->where('statut_paiement', '!=', 'paye');
            }
        }

        // Search by user
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('emprunt.utilisateur', function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%");
            });
        }

        $penalites = $query->orderByDesc('date_creation')->paginate(15);

        // Stats
        $stats = [
            'total' => Penalite::count(),
            'non_paye' => Penalite::where('statut_paiement', 'non_paye')->count(),
            'paye' => Penalite::where('statut_paiement', 'paye')->count(),
            'montant_du' => Penalite::where('statut_paiement', 'non_paye')->sum('montant'),
        ];

        return view('admin.penalites.index', compact('penalites', 'stats'));
    }

    /**
     * Show the form for creating a new penalty.
     */
    public function create()
    {
        $emprunts = Emprunt::with(['utilisateur', 'exemplaire.ouvrage'])
                           ->whereNull('date_retour_effective')
                           ->get();
        
        return view('admin.penalites.create', compact('emprunts'));
    }

    /**
     * Store a newly created penalty.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_emprunt' => 'required|exists:emprunt,id_emprunt',
            'type_penalite' => 'required|in:retard,deterioration,perte',
            'montant' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Get the utilisateur from the emprunt
        $emprunt = Emprunt::findOrFail($request->id_emprunt);

        Penalite::create([
            'id_utilisateur' => $emprunt->id_utilisateur,
            'id_emprunt' => $request->id_emprunt,
            'montant' => $request->montant,
            'motif' => $request->type_penalite,
            'date_creation' => now(),
            'statut_paiement' => 'non_paye',
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.penalites.index')
                         ->with('success', 'Pénalité créée avec succès.');
    }

    /**
     * Display the specified penalty.
     */
    public function show(string $id)
    {
        $penalite = Penalite::with(['emprunt.utilisateur', 'emprunt.exemplaire.ouvrage'])
                            ->findOrFail($id);
        
        return view('admin.penalites.show', compact('penalite'));
    }

    /**
     * Mark penalty as paid.
     */
    public function markAsPaid(string $id)
    {
        $penalite = Penalite::findOrFail($id);
        
        $penalite->update([
            'statut_paiement' => 'paye',
            'date_paiement' => now(),
        ]);

        return redirect()->route('admin.penalites.index')
                         ->with('success', 'Pénalité marquée comme payée.');
    }

    /**
     * Remove the specified penalty.
     */
    public function destroy(string $id)
    {
        $penalite = Penalite::findOrFail($id);
        $penalite->delete();

        return redirect()->route('admin.penalites.index')
                         ->with('success', 'Pénalité supprimée.');
    }
}
