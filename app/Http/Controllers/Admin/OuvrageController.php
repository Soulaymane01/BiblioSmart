<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ouvrage;
use App\Models\Auteur;
use App\Models\Editeur;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OuvrageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Ouvrage::with(['auteurs', 'editeur']);

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('titre', 'like', "%{$search}%")
                  ->orWhereHas('auteurs', function($q) use ($search) {
                      $q->where('nom', 'like', "%{$search}%")
                        ->orWhere('prenom', 'like', "%{$search}%");
                  });
        }

        $ouvrages = $query->paginate(15);
        return view('admin.ouvrages.index', compact('ouvrages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $auteurs = Auteur::orderBy('nom')->get();
        $editeurs = Editeur::orderBy('nom_editeur')->get();
        $categories = Categorie::orderBy('nom_categorie')->get();
        return view('admin.ouvrages.create', compact('auteurs', 'editeurs', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'isbn' => 'required|string|unique:ouvrage,isbn|max:20',
            'titre' => 'required|string|max:255',
            'annee_publication' => 'nullable|integer',
            'genre' => 'nullable|string|max:100', // Assuming 'genre' is column, or we use category?
            'id_editeur' => 'required|exists:editeur,id_editeur',
            'auteurs' => 'array|exists:auteur,id_auteur',
            'categories' => 'array|exists:categorie,id_categorie',
            'image_couverture' => 'nullable|image|max:2048',
            'resume' => 'nullable|string',
            'langue' => 'nullable|string|max:50',
            'nombre_pages' => 'nullable|integer',
        ]);

        $data = $request->except(['image_couverture', 'auteurs', 'categories']);

        if ($request->hasFile('image_couverture')) {
            $path = $request->file('image_couverture')->store('couvertures', 'public');
            $data['image_couverture'] = $path;
        }

        $ouvrage = Ouvrage::create($data);

        if ($request->has('auteurs')) {
            $ouvrage->auteurs()->sync($request->input('auteurs'));
        }

        if ($request->has('categories')) {
            $ouvrage->categories()->sync($request->input('categories'));
        }

        return redirect()->route('admin.ouvrages.index')->with('success', 'Ouvrage créé avec succès.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $isbn)
    {
        $ouvrage = Ouvrage::with(['auteurs', 'categories'])->findOrFail($isbn);
        $auteurs = Auteur::orderBy('nom')->get();
        $editeurs = Editeur::orderBy('nom_editeur')->get();
        $categories = Categorie::orderBy('nom_categorie')->get();
        
        return view('admin.ouvrages.edit', compact('ouvrage', 'auteurs', 'editeurs', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $isbn)
    {
        $ouvrage = Ouvrage::findOrFail($isbn);

        $request->validate([
            'titre' => 'required|string|max:255',
            'annee_publication' => 'nullable|integer',
            'id_editeur' => 'required|exists:editeur,id_editeur',
            'auteurs' => 'array|exists:auteur,id_auteur',
            'categories' => 'array|exists:categorie,id_categorie',
            'image_couverture' => 'nullable|image|max:2048',
            'resume' => 'nullable|string',
            'langue' => 'nullable|string|max:50',
            'nombre_pages' => 'nullable|integer',
        ]);

        $data = $request->except(['image_couverture', 'auteurs', 'categories']);

        if ($request->hasFile('image_couverture')) {
            // Delete old image
            if ($ouvrage->image_couverture) {
                Storage::disk('public')->delete($ouvrage->image_couverture);
            }
            $path = $request->file('image_couverture')->store('couvertures', 'public');
            $data['image_couverture'] = $path;
        }

        $ouvrage->update($data);

        if ($request->has('auteurs')) {
            $ouvrage->auteurs()->sync($request->input('auteurs'));
        }
        
        if ($request->has('categories')) {
            $ouvrage->categories()->sync($request->input('categories'));
        }

        return redirect()->route('admin.ouvrages.index')->with('success', 'Ouvrage mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $isbn)
    {
        $ouvrage = Ouvrage::findOrFail($isbn);
        
        if ($ouvrage->image_couverture) {
            Storage::disk('public')->delete($ouvrage->image_couverture);
        }
        
        // Detach relations logic handled by FK or manual? 
        // Typically soft delete or detach. Assuming cascade or manual detach.
        $ouvrage->auteurs()->detach();
        $ouvrage->categories()->detach();
        $ouvrage->delete();

        return redirect()->route('admin.ouvrages.index')->with('success', 'Ouvrage supprimé.');
    }
}
