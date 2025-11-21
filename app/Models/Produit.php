<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class produit extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'price', 'quantity'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    protected $appends = [
        'admin'
    ];

}






