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
            'email' => 'alvaradojose@example.com',
            'password' => Hash::make('password123'), 
            'phone' => '1234567890',
            'role' => 'admin',
            'photo' => 'ratero.png', 
        ]);
        User::forceCreate([
            'name' => 'Evelio Alvarez',
            'email' => 'evelio@example.com',
            'password' => Hash::make('password123'), 
            'phone' => '1234567890',
            'role' => 'user',
            'photo' => 'Evelio.jpg', 
        ]);
        User::forceCreate([
            'name' => 'Oliver Mondragon',
            'email' => 'oliver@example.com',
            'password' => Hash::make('password123'), 
            'phone' => '1234567890',
            'role' => 'admin',
            'photo' => 'yo.jpg', 
        ]);
        User::forceCreate([
            'name' => 'Emiliano Flores',
            'email' => 'emiliano@example.com',
            'password' => Hash::make('password123'), 
            'phone' => '1234567890',
            'role' => 'user',
            'photo' => 'Emi.jpg', 
        ]);
        User::forceCreate([
            'name' => 'Carlos Cardona',
            'email' => 'jorge@example.com',
            'password' => Hash::make('password123'), 
            'phone' => '1234567890',
            'role' => 'user',
            'photo' => 'Cardona.jpg', 
        ]);
        User::forceCreate([
            'name' => 'Rodrigo Salgado',
            'email' => 'rodrigo@example.com',
            'password' => Hash::make('password123'), 
            'phone' => '1234567890',
            'role' => 'user',
            'photo' => 'ratero.png', 
        ]);
        
    }
}
