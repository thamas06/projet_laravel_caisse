<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Achat; // On créera ce modèle pour les achats
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Liste des utilisateurs
    public function listUsers() {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    // Formulaire création utilisateur
    public function createUserForm() {
        return view('admin.users.create');
    }

    // Stocker nouvel utilisateur
    public function storeUser(Request $request) {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6',
            'role'=>'required|in:admin,manager,caissiere'
        ]);

        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>$request->role
        ]);

        return redirect()->route('admin.users')->with('success', 'Utilisateur créé avec succès.');
    }

    // Liste des achats
    public function listAchats() {
        $achats = Achat::all();
        return view('admin.achats.index', compact('achats'));
    }

    // Formulaire création achat
    public function createAchatForm() {
        return view('admin.achats.create');
    }

       public function index()
    {
        return view('dashboards.admin'); // Assure-toi que cette vue existe
    }

    // Stocker un achat
    public function storeAchat(Request $request) {
        $request->validate([
            'user_id'=>'required|exists:users,id',
            'produit'=>'required',
            'quantite'=>'required|integer|min:1',
            'prix'=>'required|numeric|min:0'
        ]);

        Achat::create($request->all());

        return redirect()->route('admin.achats')->with('success', 'Achat enregistré.');
    }
}

