<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable; // Permet l'utilisation des factories et des notifications

    /**
     * Les attributs pouvant être remplis en masse (mass assignment).
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',        // Nom de l'utilisateur
        'email',       // Email de l'utilisateur
        'password',    // Mot de passe (sera hashé automatiquement)
        'role',        // Rôle de l'utilisateur (admin, manager, caissiere)
    ];

    /**
     * Les attributs à masquer lors de la sérialisation (JSON, array).
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',        // On ne veut jamais exposer le mot de passe
        'remember_token',  // Token pour "se souvenir de moi"
    ];

    /**
     * Casts des attributs : permet de convertir les types automatiquement.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime', // Transforme en objet DateTime
            'password' => 'hashed',            // Hash automatique du mot de passe
        ];
    }

    /**
     * Vérifie si l'utilisateur a le rôle "admin".
     *
     * @return bool
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Vérifie si l'utilisateur a le rôle "manager".
     *
     * @return bool
     */
    public function isManager()
    {
        return $this->role === 'manager';
    }

    /**
     * Vérifie si l'utilisateur a le rôle "caissiere".
     *
     * @return bool
     */
    public function isCaissiere()
    {
        return $this->role === 'caissiere';
    }
 


}
