<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Succursale;
use App\Models\Exemplaire;
use Illuminate\Http\Request;

class SuccursaleController extends Controller
{
    /**
     * Display a listing of branches.
     */
    public function index()
    {
        $succursales = Succursale::withCount('exemplaires')->paginate(15);
    
    // Stats for all branches (not just the current page)
    $stats = [
        'total' => Succursale::count(),
        'actives' => Succursale::where('actif', true)->count(),
        'total_exemplaires' => \DB::table('exemplaire')->count(),
    ];
        
        return view('admin.succursales.index', compact('succursales','stats'));
    }

    /**
     * Show the form for creating a new branch.
     */
    public function create()
    {
        return view('admin.succursales.create');
    }

    /**
     * Store a newly created branch.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'adresse' => 'required|string|max:255',
            'ville' => 'required|string|max:100',
            'code_postal' => 'required|string|max:10',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'horaires_ouverture' => 'nullable|string',
        ]);

        Succursale::create($request->all());

        return redirect()->route('admin.succursales.index')
                         ->with('success', 'Succursale créée avec succès.');
    }

    /**
     * Display the specified branch.
     */
    public function show(string $id)
    {
        $succursale = Succursale::with(['exemplaires.ouvrage'])->findOrFail($id);
        
        // Stats for this branch
        $stats = [
            'total_exemplaires' => $succursale->exemplaires->count(),
            'disponibles' => $succursale->exemplaires->where('disponible', true)->count(),
            'empruntes' => $succursale->exemplaires->where('disponible', false)->count(),
        ];
        
        return view('admin.succursales.show', compact('succursale', 'stats'));
    }

    /**
     * Show the form for editing the branch.
     */
    public function edit(string $id)
    {
        $succursale = Succursale::findOrFail($id);
        
        return view('admin.succursales.edit', compact('succursale'));
    }

    /**
     * Update the specified branch.
     */
    public function update(Request $request, string $id)
    {
        $succursale = Succursale::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:100',
            'adresse' => 'required|string|max:255',
            'ville' => 'required|string|max:100',
            'code_postal' => 'required|string|max:10',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'horaires_ouverture' => 'nullable|string',
        ]);

        $succursale->update($request->all());

        return redirect()->route('admin.succursales.index')
                         ->with('success', 'Succursale mise à jour avec succès.');
    }

    /**
     * Remove the specified branch.
     */
    public function destroy(string $id)
    {
        $succursale = Succursale::withCount('exemplaires')->findOrFail($id);
        
        if ($succursale->exemplaires_count > 0) {
            return back()->withErrors(['error' => 'Impossible de supprimer une succursale contenant des exemplaires.']);
        }
        
        $succursale->delete();

        return redirect()->route('admin.succursales.index')
                         ->with('success', 'Succursale supprimée.');
    }
}
