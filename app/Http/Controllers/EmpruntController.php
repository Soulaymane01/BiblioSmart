<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\Ouvrage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmpruntController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $emprunts = Emprunt::with(['exemplaire.ouvrage', 'exemplaire.succursale'])
                           ->where('id_utilisateur', Auth::id())
                           ->orderByDesc('date_emprunt')
                           ->paginate(10);

        return view('member.emprunts.index', compact('emprunts'));
    }

    // Add other methods like store/update later as needed for admin or checkout process
}
