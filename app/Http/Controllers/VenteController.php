<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\Achat;

class VenteController extends Controller
{
    public function index()
    {
        $produits = Produit::all();
        
        return view('admin.vente.index', compact('produits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'quantite' => 'required|integer|min:1',
        ]);

        Achat::create([
            'user_id' => auth()->id(),
            'produit_id' => $request->produit_id,
            'quantite' => $request->quantite,
        ]);

        return redirect()->back()->with('success', 'Achat enregistré avec succès !');
    }
}

