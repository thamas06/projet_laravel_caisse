<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achat extends Model
{
    protected $fillable = [ 'produit', 'quantite', 'prix'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}

