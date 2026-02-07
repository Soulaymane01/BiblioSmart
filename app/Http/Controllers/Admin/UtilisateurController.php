<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use App\Models\TypeUtilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UtilisateurController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        $query = Utilisateur::with('type');

        // Filter by type
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('id_type', $request->type);
        }

        // Filter by status
        if ($request->has('statut') && $request->statut !== 'all') {
            $query->where('statut_compte', $request->statut);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('numero_carte', 'like', "%{$search}%");
            });
        }

        $utilisateurs = $query->orderBy('nom')->paginate(15);
        $types = TypeUtilisateur::all();

        // Stats
        $stats = [
            'total' => Utilisateur::count(),
            'actifs' => Utilisateur::where('statut_compte', 'actif')->count(),
            'suspendus' => Utilisateur::where('statut_compte', 'suspendu')->count(),
        ];

        return view('admin.utilisateurs.index', compact('utilisateurs', 'types', 'stats'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $types = TypeUtilisateur::all();
        return view('admin.utilisateurs.create', compact('types'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|string|email|max:255|unique:utilisateur,email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'id_type' => 'required|exists:type_utilisateur,id_type',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'code_postal' => 'nullable|string|max:10',
            'ville' => 'nullable|string|max:100',
            'date_naissance' => 'nullable|date',
        ]);

        // Generate card number
        $lastUser = Utilisateur::orderByDesc('id_utilisateur')->first();
        echo $lastUser;
        $cardNumber = 'BIB' . str_pad(($lastUser ? $lastUser->id_utilisateur + 1 : 1), 6, '0', STR_PAD_LEFT);

        Utilisateur::create([
            'numero_carte' => $cardNumber,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'id_type' => $request->id_type,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
            'code_postal' => $request->code_postal,
            'ville' => $request->ville,
            'date_naissance' => $request->date_naissance,
            'date_inscription' => now(),
            'date_expiration' => now()->addYear(),
            'statut_compte' => 'actif',
        ]);

        return redirect()->route('admin.utilisateurs.index')
                         ->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Display the specified user.
     */
    public function show(string $id)
    {
        $utilisateur = Utilisateur::with(['type'])
                                  ->findOrFail($id);
        
        // Get recent activity
        $recentEmprunts = $utilisateur->emprunts()->with('exemplaire.ouvrage')
                                      ->orderByDesc('date_emprunt')
                                      ->take(5)->get();
        
        $recentReservations = $utilisateur->reservations()->with('ouvrage')
                                          ->orderByDesc('date_reservation')
                                          ->take(5)->get();

        return view('admin.utilisateurs.show', compact('utilisateur', 'recentEmprunts', 'recentReservations'));
    }

    /**
     * Show the form for editing the user.
     */
    public function edit(string $id)
    {
        $utilisateur = Utilisateur::findOrFail($id);
        $types = TypeUtilisateur::all();
        
        return view('admin.utilisateurs.edit', compact('utilisateur', 'types'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, string $id)
    {
        $utilisateur = Utilisateur::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|string|email|max:255|unique:utilisateur,email,' . $id . ',id_utilisateur',
            'id_type' => 'required|exists:type_utilisateur,id_type',
            'statut_compte' => 'required|in:actif,suspendu,expire',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'code_postal' => 'nullable|string|max:10',
            'ville' => 'nullable|string|max:100',
            'date_naissance' => 'nullable|date',
            'date_expiration' => 'nullable|date',
        ]);

        $data = $request->except(['password', 'password_confirmation']);
        
        // Update password if provided
        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $utilisateur->update($data);

        return redirect()->route('admin.utilisateurs.index')
                         ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    /**
     * Remove the specified user.
     */
    public function destroy(string $id)
    {
        $utilisateur = Utilisateur::findOrFail($id);
        
        // Don't actually delete, just deactivate
        $utilisateur->update(['statut_compte' => 'suspendu']);

        return redirect()->route('admin.utilisateurs.index')
                         ->with('success', 'Utilisateur désactivé.');
    }
}
