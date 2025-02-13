<?php

namespace Database\Seeders;

use App\Models\RealEstate;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        $messages = [
            ['Mariana López', 'mariana@example.com', '5544332211', '¡Hola! ¿Sigue disponible? Me interesa agendar una visita este fin de semana.'],
            ['Daniel Ortega', 'daniel@example.com', '3311223344', '¿Aceptan mascotas? Tenemos un perro mediano.'],
            ['Lucía Ramírez', 'lucia@example.com', '8187654321', '¿El precio incluye mantenimiento? Gracias.'],
            ['Pedro Sánchez', 'pedro@example.com', '9991122334', 'Busco contrato por un año, ¿es posible?'],
        ];

        RealEstate::orderBy('id')->take(4)->get()->each(function (RealEstate $realEstate, int $i) use ($messages) {
            [$name, $email, $phone, $message] = $messages[$i];

            $sentAt = now()->subDays($i * 2 + 1)->setTime(9 + $i * 3, 15 * $i);

            $realEstate->user->messages()->forceCreate([
                'created_at' => $sentAt,
                'updated_at' => $sentAt,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'message' => $message,
                'real_estate_id' => $realEstate->id,
            ]);
        });
    }
}
