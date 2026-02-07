<?php

namespace App\Http\Controllers;

use App\Models\Ouvrage;
use App\Models\Categorie;
use Illuminate\Http\Request;

class OuvrageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Ouvrage::with(['auteurs', 'editeur', 'categories']);

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('titre', 'like', "%{$search}%")
                  ->orWhereHas('auteurs', function($q) use ($search) {
                      $q->where('nom', 'like', "%{$search}%")
                        ->orWhere('prenom', 'like', "%{$search}%");
                  });
        }

        if ($request->has('categorie')) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('id_categorie', $request->input('categorie'));
            });
        }

        $ouvrages = $query->paginate(12);
        
        // If categories are needed for filter sidebar
        $categories = Categorie::whereNull('categorie_parent')->with('enfants')->get();

        return view('ouvrages.index', compact('ouvrages', 'categories'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $isbn)
    {
        $ouvrage = Ouvrage::with(['auteurs', 'editeur', 'categories', 'exemplaires.succursale', 'exemplaires.emprunts', 'avis.utilisateur'])
                          ->findOrFail($isbn);
                          
        return view('ouvrages.show', compact('ouvrage'));
    }
}
