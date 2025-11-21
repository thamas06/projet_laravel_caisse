<?php

namespace Database\Factories;

use App\Models\produit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProduitFactory extends Factory
{
    protected $model = produit::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' =>fake()->name(),
            'price' =>fake()->numberBetween(5000, 500000),
            'quantity' =>fake()->numberBetween(1, 100),
        ];
    }
}
