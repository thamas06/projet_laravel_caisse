<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function users(Request $request)
    {
        // Validation
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Tentative de connexion
        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            // Récupération du rôle dans la base
            $role = Auth::user()->role;

            // REDIRECTION SELON LE ROLE
            if ($role === 'admin') {
                return redirect('/admin/dashboard');
            }

            if ($role === 'manager') {
                return redirect('/manager/dashboard');
            }

            if ($role === 'caissiere') {
                return redirect('/caisse/dashboard');
            }

            // si aucun rôle
            return redirect('/login');
        }

        // En cas d'échec
        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
