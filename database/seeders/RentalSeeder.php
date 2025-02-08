<?php

namespace Database\Seeders;

use App\Models\RealEstate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class RentalSeeder extends Seeder
{
    private const REVIEWS = [
        5 => ['Excelente lugar, el propietario siempre estuvo al pendiente.', 'Todo tal cual las fotos, muy recomendable.', 'La mejor experiencia de renta que he tenido.'],
        4 => ['Muy buena ubicación, solo el estacionamiento es algo justo.', 'Espacios amplios y bien iluminados.', 'Buena relación precio-calidad.'],
        3 => ['Cumple, aunque tardaron en arreglar el calentador.', 'Zona tranquila pero lejos del transporte.'],
        2 => ['Hubo problemas con la humedad en temporada de lluvias.'],
    ];

    private const REASONS = ['Fin de contrato', 'Cambio de trabajo a otra ciudad', 'Compra de vivienda propia', 'Necesitábamos más espacio'];

    public function run(): void
    {
        mt_srand(2024);

        RealEstate::with('user')->get()->each(function (RealEstate $realEstate) {
            $tenants = User::whereKeyNot($realEstate->user_id)->inRandomOrder()->limit(4)->get();
            $start = Carbon::create(2021, mt_rand(1, 12), 1);

            foreach ($tenants->take(mt_rand(1, 3)) as $tenant) {
                $end = $start->copy()->addMonths(mt_rand(6, 14))->subDay();

                if ($end->isFuture()) {
                    break;
                }

                $rental = $realEstate->rentals()->create([
                    'user_id' => $tenant->id,
                    'rent_start' => $start,
                    'rent_end' => $end,
                    'reason_end' => self::REASONS[array_rand(self::REASONS)],
                ]);

                $rating = [5, 5, 5, 4, 4, 4, 4, 3, 2][mt_rand(0, 8)];
                $reviewedAt = $end->copy()->addDays(mt_rand(1, 20));
                $rental->comment()->forceCreate([
                    'user_id' => $tenant->id,
                    'comment' => self::REVIEWS[$rating][array_rand(self::REVIEWS[$rating])],
                    'rating' => $rating,
                    'created_at' => $reviewedAt,
                    'updated_at' => $reviewedAt,
                ]);

                $start = $end->copy()->addDays(mt_rand(10, 60));
            }

            if ($realEstate->is_occupied) {
                $realEstate->rentals()->create([
                    'user_id' => $tenants->last()->id,
                    'rent_start' => now()->subMonths(mt_rand(1, 5))->startOfMonth(),
                ]);
            }
        });
    }
}
