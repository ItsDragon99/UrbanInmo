<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Photo;
use App\Models\RealEstate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;

class RealEstateSeeder extends Seeder
{
    public function run(): void
    {
        $owners = User::pluck('id', 'email');

        foreach ($this->properties() as $data) {
            $address = Address::create($data['address']);

            $realEstate = RealEstate::create([
                ...collect($data)->except(['owner', 'address', 'photos'])->all(),
                'user_id' => $owners[$data['owner']],
                'address_id' => $address->id,
            ]);

            foreach ($data['photos'] as $n) {
                $file = sprintf('foto-%02d.jpg', $n);
                Storage::disk('public')->putFileAs(Photo::DIRECTORY, new File(__DIR__.'/images/'.$file), $file);
                $realEstate->photos()->create(['photo' => $file]);
            }
        }
    }

    // fotos de unsplash.com (licencia unsplash)
    private function properties(): array
    {
        $mx = fn (string $address, string $zip, string $city, string $state, float $x, float $y) => [
            'address' => $address, 'zipcode' => $zip, 'city' => $city, 'state' => $state,
            'country' => 'México', 'x' => $x, 'y' => $y,
        ];

        return [
            [
                'owner' => 'evelio@example.com', 'title' => 'Casa cerca de la playa',
                'description' => 'Casa de dos plantas a unos minutos del malecón, con alberca, terraza y cocina integral. Ideal para familias que buscan tranquilidad junto al mar.',
                'type' => 'Casa', 'size' => 200, 'rooms' => 3, 'bathrooms' => 2, 'price' => 18500,
                'has_garage' => true, 'has_garden' => true, 'has_patio' => true,
                'address' => $mx('Barrio San José #111', '24040', 'San Francisco de Campeche', 'Campeche', 19.833721, -90.538475),
                'photos' => [14, 13],
            ],
            [
                'owner' => 'oliver@example.com', 'title' => 'Casa en Fraccionamiento Las Lomas',
                'description' => 'Casa con jardín amplio en fraccionamiento privado con vigilancia 24 horas. Sala con doble altura y estudio.',
                'type' => 'Casa', 'size' => 120, 'rooms' => 3, 'bathrooms' => 3, 'price' => 20000,
                'has_garage' => true, 'has_garden' => true, 'has_patio' => false,
                'address' => $mx('Loma del Parque #180', '58170', 'Morelia', 'Michoacán', 19.689030, -101.229378),
                'photos' => [16, 9],
            ],
            [
                'owner' => 'emiliano@example.com', 'title' => 'Departamento en Coyoacán',
                'description' => 'Departamento iluminado cerca del Auditorio y de Ciudad Universitaria. Edificio con elevador y balcón en cada unidad.',
                'type' => 'Departamento', 'size' => 117, 'rooms' => 3, 'bathrooms' => 2, 'price' => 17000,
                'has_garage' => true, 'has_garden' => false, 'has_patio' => false,
                'address' => $mx('Cerrada Coyamel #203B', '04369', 'Coyoacán', 'Ciudad de México', 19.333551, -99.165089),
                'photos' => [3, 5, 4],
            ],
            [
                'owner' => 'emiliano@example.com', 'title' => 'Departamento en Santa Catarina',
                'description' => 'Departamento remodelado en el corazón de Santa Catarina, a pasos de plazas comerciales y transporte.',
                'type' => 'Departamento', 'size' => 92, 'rooms' => 2, 'bathrooms' => 2, 'price' => 14500,
                'has_garage' => true, 'has_garden' => false, 'has_patio' => true,
                'address' => $mx('Manuel Ordoñez #215', '66350', 'Santa Catarina', 'Nuevo León', 25.673914, -100.463590),
                'photos' => [23, 18],
            ],
            [
                'owner' => 'jorge@example.com', 'title' => 'Casa en Providencia',
                'description' => 'Casa estilo cabaña en una de las colonias más arboladas de Guadalajara. Chimenea, cuarto de servicio y cochera para dos autos.',
                'type' => 'Casa', 'size' => 150, 'rooms' => 3, 'bathrooms' => 2, 'price' => 22000,
                'has_garage' => true, 'has_garden' => true, 'has_patio' => true,
                'address' => $mx('Montevideo #2477', '44630', 'Guadalajara', 'Jalisco', 20.703189, -103.381780),
                'photos' => [15, 19],
            ],
            [
                'owner' => 'rodrigo@example.com', 'title' => 'Villa con alberca en Mérida',
                'description' => 'Villa colonial restaurada con alberca, palapa y jardín tropical en el norte de Mérida.',
                'type' => 'Casa', 'size' => 260, 'rooms' => 4, 'bathrooms' => 3, 'price' => 32000,
                'has_garage' => true, 'has_garden' => true, 'has_patio' => true,
                'address' => $mx('Calle 21 #98, Montes de Amé', '97115', 'Mérida', 'Yucatán', 21.022330, -89.617760),
                'photos' => [1, 22],
            ],
            [
                'owner' => 'alvaradojose@example.com', 'title' => 'Residencia moderna en San Pedro',
                'description' => 'Residencia de autor con alberca infinita, vista a la Sierra Madre y acabados de lujo.',
                'type' => 'Casa', 'size' => 340, 'rooms' => 4, 'bathrooms' => 4, 'price' => 55000,
                'has_garage' => true, 'has_garden' => true, 'has_patio' => true,
                'address' => $mx('Av. Vasconcelos #1450', '66220', 'San Pedro Garza García', 'Nuevo León', 25.651040, -100.379890),
                'photos' => [17, 8],
            ],
            [
                'owner' => 'oliver@example.com', 'title' => 'Casa contemporánea en Juriquilla',
                'description' => 'Casa nueva en privada con amenidades: casa club, gimnasio y áreas verdes. Cocina abierta y doble altura.',
                'type' => 'Casa', 'size' => 210, 'rooms' => 3, 'bathrooms' => 3, 'price' => 26000,
                'has_garage' => true, 'has_garden' => true, 'has_patio' => false,
                'address' => $mx('Paseo de la Rica #320', '76226', 'Juriquilla', 'Querétaro', 20.705900, -100.447100),
                'photos' => [21, 20, 12],
                'is_occupied' => true,
            ],
            [
                'owner' => 'evelio@example.com', 'title' => 'Oficina en Polanco',
                'description' => 'Oficina acondicionada con sala de juntas, recepción y vista panorámica. Lista para operar.',
                'type' => 'Oficina', 'size' => 180, 'rooms' => 4, 'bathrooms' => 2, 'price' => 48000,
                'has_garage' => true, 'has_garden' => false, 'has_patio' => false,
                'address' => $mx('Av. Presidente Masaryk #250', '11560', 'Miguel Hidalgo', 'Ciudad de México', 19.431990, -99.195810),
                'photos' => [7],
            ],
            [
                'owner' => 'jorge@example.com', 'title' => 'Cabaña en Valle de Bravo',
                'description' => 'Cabaña de madera rodeada de bosque, a diez minutos del lago. Perfecta para fines de semana largos.',
                'type' => 'Casa', 'size' => 95, 'rooms' => 2, 'bathrooms' => 1, 'price' => 12000,
                'has_garage' => false, 'has_garden' => true, 'has_patio' => true,
                'address' => $mx('Camino a Avándaro #45', '51200', 'Valle de Bravo', 'Estado de México', 19.192000, -100.131900),
                'photos' => [2, 11],
                'is_occupied' => true,
            ],
            [
                'owner' => 'alvaradojose@example.com', 'title' => 'Casa con alberca en Cancún',
                'description' => 'Casa minimalista en zona residencial con alberca privada, a quince minutos de la zona hotelera.',
                'type' => 'Casa', 'size' => 230, 'rooms' => 3, 'bathrooms' => 3, 'price' => 38000,
                'has_garage' => true, 'has_garden' => true, 'has_patio' => true,
                'address' => $mx('Av. Huayacán #1200', '77560', 'Cancún', 'Quintana Roo', 21.096500, -86.845700),
                'photos' => [10, 24],
            ],
            [
                'owner' => 'emiliano@example.com', 'title' => 'Oficina en Zapopan',
                'description' => 'Piso de oficina abierto con cocineta y espacio para 20 personas, junto a Andares.',
                'type' => 'Oficina', 'size' => 220, 'rooms' => 3, 'bathrooms' => 2, 'price' => 41000,
                'has_garage' => true, 'has_garden' => false, 'has_patio' => false,
                'address' => $mx('Blvd. Puerta de Hierro #5153', '45116', 'Zapopan', 'Jalisco', 20.710400, -103.412500),
                'photos' => [6],
            ],
        ];
    }
}
