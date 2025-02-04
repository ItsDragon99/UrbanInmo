<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public const PASSWORD = 'password123';

    public function run(): void
    {
        $users = [
            ['José Alvarado', 'alvaradojose@example.com', Role::Admin],
            ['Oliver Mondragon', 'oliver@example.com', Role::Admin],
            ['Emiliano Flores', 'emiliano@example.com', Role::Mod],
            ['Evelio Alvarez', 'evelio@example.com', Role::User],
            ['Carlos Cardona', 'jorge@example.com', Role::User],
            ['Rodrigo Salgado', 'rodrigo@example.com', Role::User],
        ];

        foreach ($users as [$name, $email, $role]) {
            User::factory()->create([
                'name' => $name,
                'email' => $email,
                'password' => self::PASSWORD,
                'role' => $role,
            ]);
        }

        User::factory()->count(6)->create(['password' => self::PASSWORD]);
    }
}
