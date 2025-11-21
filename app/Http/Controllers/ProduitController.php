<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;

class ProduitController extends Controller
{
    // Afficher tous les produits
    public function index()
    {
        $produits = Produit::all(); // Récupère tous les produits
        return view('produits.index', compact('produits'));
    }

    // Ajouter un produit (optionnel si admin)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
        ]);

        Produit::create($request->all());

        return redirect()->back()->with('success', 'Produit ajouté avec succès !');
    }
}
