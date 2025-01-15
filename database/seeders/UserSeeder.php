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
        //6 usuarios
        User::forceCreate([
            'name' => 'José Alvarado',
            'email' => 'AlvaradoJose@example.com',
            'password' => Hash::make('password123'), 
            'phone' => '1234567890',
            'role' => 'admin',
            'photo' => 'ratero.png', 
        ]);
        User::forceCreate([
            'name' => 'Evelio Alvarez',
            'email' => 'Evelio@example.com',
            'password' => Hash::make('password123'), 
            'phone' => '1234567890',
            'role' => 'user',
            'photo' => 'Evelio.jpg', 
        ]);
        User::forceCreate([
            'name' => 'Oliver Mondragon',
            'email' => 'Oliver@example.com',
            'password' => Hash::make('password123'), 
            'phone' => '1234567890',
            'role' => 'admin',
            'photo' => 'yo.jpg', 
        ]);
        User::forceCreate([
            'name' => 'Emiliano Flores',
            'email' => 'Emiliano@example.com',
            'password' => Hash::make('password123'), 
            'phone' => '1234567890',
            'role' => 'user',
            'photo' => 'Emi.jpg', 
        ]);
        User::forceCreate([
            'name' => 'Carlos Cardona',
            'email' => 'Jorge@example.com',
            'password' => Hash::make('password123'), 
            'phone' => '1234567890',
            'role' => 'user',
            'photo' => 'Cardona.jpg', 
        ]);
        User::forceCreate([
            'name' => 'Rodrigo Salgado',
            'email' => 'Rodrigo@example.com',
            'password' => Hash::make('password123'), 
            'phone' => '1234567890',
            'role' => 'user',
            'photo' => 'ratero.png', 
        ]);
        
    }
}
