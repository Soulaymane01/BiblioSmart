<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Emprunt;
use App\Models\Exemplaire;
use App\Models\Utilisateur;
use App\Models\Ouvrage;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EmpruntController extends Controller
{
    /**
     * Display a listing of loans.
     */
    public function index(Request $request)
    {
        $query = Emprunt::with(['utilisateur', 'exemplaire.ouvrage', 'exemplaire.succursale']);

        // Filter by status
        if ($request->has('statut')) {
            switch ($request->statut) {
                case 'en_cours':
                    $query->whereNull('date_retour_effective');
                    break;
                case 'en_retard':
                    $query->whereNull('date_retour_effective')
                          ->where('date_retour_prevue', '<', now());
                    break;
                case 'retourne':
                    $query->whereNotNull('date_retour_effective');
                    break;
            }
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('utilisateur', function($q2) use ($search) {
                    $q2->where('nom', 'like', "%{$search}%")
                       ->orWhere('prenom', 'like', "%{$search}%");
                })->orWhereHas('exemplaire.ouvrage', function($q2) use ($search) {
                    $q2->where('titre', 'like', "%{$search}%");
                });
            });
        }

        $emprunts = $query->orderByDesc('date_emprunt')->paginate(15);

        // Stats
        $stats = [
            'total' => Emprunt::count(),
            'en_cours' => Emprunt::whereNull('date_retour_effective')->count(),
            'en_retard' => Emprunt::whereNull('date_retour_effective')
                                  ->where('date_retour_prevue', '<', now())->count(),
            'retourne' => Emprunt::whereNotNull('date_retour_effective')->count(),
        ];

        return view('admin.emprunts.index', compact('emprunts', 'stats'));
    }

    /**
     * Show the form for creating a new loan (checkout).
     */
    public function create()
    {
        $utilisateurs = Utilisateur::orderBy('nom')->get();
        $exemplaires = Exemplaire::with(['ouvrage', 'succursale'])
                                 ->where('etat', 'disponible')
                                 ->get();
        
        return view('admin.emprunts.create', compact('utilisateurs', 'exemplaires'));
    }

    /**
     * Store a newly created loan.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_utilisateur' => 'required|exists:utilisateur,id_utilisateur',
            'id_exemplaire' => 'required|exists:exemplaire,id_exemplaire',
            'date_retour_prevue' => 'required|date|after:today',
        ]);

        // Check if exemplaire is available
        $exemplaire = Exemplaire::findOrFail($request->id_exemplaire);
        if (!$exemplaire->disponible) {
            return back()->withErrors(['id_exemplaire' => 'Cet exemplaire n\'est pas disponible.']);
        }

        // Create loan
        Emprunt::create([
            'id_utilisateur' => $request->id_utilisateur,
            'id_exemplaire' => $request->id_exemplaire,
            'date_emprunt' => now(),
            'date_retour_prevue' => $request->date_retour_prevue,
            'nombre_renouvellements' => 0,
            'statut' => 'en_cours',
        ]);

        return redirect()->route('admin.emprunts.index')
                         ->with('success', 'Emprunt créé avec succès.');
    }

    /**
     * Display the specified loan.
     */
    public function show(string $id)
    {
        $emprunt = Emprunt::with(['utilisateur', 'exemplaire.ouvrage.auteurs', 'exemplaire.succursale', 'penalites'])
                          ->findOrFail($id);
        
        return view('admin.emprunts.show', compact('emprunt'));
    }

    /**
     * Show the form for editing the loan.
     */
    public function edit(string $id)
    {
        $emprunt = Emprunt::with(['utilisateur', 'exemplaire.ouvrage'])->findOrFail($id);
        
        return view('admin.emprunts.edit', compact('emprunt'));
    }

    /**
     * Update the specified loan.
     */
    public function update(Request $request, string $id)
    {
        $emprunt = Emprunt::findOrFail($id);

        $request->validate([
            'date_retour_prevue' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $emprunt->update([
            'date_retour_prevue' => $request->date_retour_prevue,
            'notes' => $request->notes,
            'nombre_renouvellements' => $emprunt->nombre_renouvellements + 1,
        ]);

        return redirect()->route('admin.emprunts.index')
                         ->with('success', 'Emprunt mis à jour avec succès.');
    }

    /**
     * Process book return.
     */
    public function returnBook(string $id)
    {
        $emprunt = Emprunt::findOrFail($id);

        if ($emprunt->date_retour_effective) {
            return back()->withErrors(['error' => 'Ce livre a déjà été retourné.']);
        }

        // Mark as returned
        $emprunt->update([
            'date_retour_effective' => now(),
            'statut' => 'termine',
        ]);

        // Availability is determined by the accessor, no need to update exemplaire

        return redirect()->route('admin.emprunts.index')
                         ->with('success', 'Livre retourné avec succès.');
    }

    /**
     * Remove the specified loan.
     */
    public function destroy(string $id)
    {
        $emprunt = Emprunt::findOrFail($id);
        $emprunt->delete();

        return redirect()->route('admin.emprunts.index')
                         ->with('success', 'Emprunt supprimé.');
    }
}
