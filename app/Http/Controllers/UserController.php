<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    
    public function index()
    {
        $users = User::all();

        return view('users.users', compact('users'));
    }

   
    public function create()
    {
        //
    }

   
    public function store(Request $request)
    {
        //
    }

   
    public function show(User $user)
    {
        //
    }

   
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    
    public function update(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,manager,caissier',
            
        ]);

        $user->role = $request->role;
        $user->save();

        return redirect()->route('users')->with('success', 'Rôle mis à jour avec succès.');
    }

  
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users')->with('success', 'Utilisateur supprimé.');
    }
}
