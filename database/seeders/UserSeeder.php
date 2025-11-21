<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    User::create([
        'name' => 'Admin',
        'email' => 'admin@test.com',
        'password' => Hash::make('admin123'),
        'role' => 'admin'
    ]);

    User::create([
        'name' => 'Manager',
        'email' => 'manager@test.com',
        'password' => Hash::make('manager123'),
        'role' => 'manager'
    ]);

    User::create([
        'name' => 'Caissiere',
        'email' => 'caisse@test.com',
        'password' => Hash::make('caisse123'),
        'role' => 'caissiere'
    ]);
   

 User::Create(
            
            [
                'name' => 'Utilisateur',
                'email'=> 'util@test.com',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]);

}
}
