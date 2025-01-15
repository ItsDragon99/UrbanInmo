<?php

namespace Database\Seeders;

use App\Models\Photo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PhotosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Photo::create([
            'real_estate_id' => 1,
            'photo' => 'uno.jpg'
        ]);
        Photo::create([
            'real_estate_id' => 1,
            'photo' => 'dos.jpg'
        ]);
        Photo::create([
            'real_estate_id' => 1,
            'photo' => 'tres.jpeg'
        ]);
        //2
        Photo::create([
            'real_estate_id' => 2,
            'photo' => 'cuatro.jpg'
        ]);
        Photo::create([
            'real_estate_id' => 2,
            'photo' => 'cinco.jpeg'
        ]);
        Photo::create([
            'real_estate_id' => 2,
            'photo' => 'seis.jpeg'
        ]);
        //3
        Photo::create([
            'real_estate_id' => 3,
            'photo' => 'siete.jpg'
        ]);
        Photo::create([
            'real_estate_id' => 3,
            'photo' => 'ocho.jpg'
        ]);
        Photo::create([
            'real_estate_id' => 3,
            'photo' => 'nueve.jpg'
        ]);
        //4
        Photo::create([
            'real_estate_id' => 4,
            'photo' => 'diez.jpg'
        ]);
        Photo::create([
            'real_estate_id' => 4,
            'photo' => 'once.jpg'
        ]);
        Photo::create([
            'real_estate_id' => 4,
            'photo' => 'doce.jpg'
        ]);
        //5
        Photo::create([
            'real_estate_id' => 5,
            'photo' => 'trece.jpg'
        ]);
        Photo::create([
            'real_estate_id' => 5,
            'photo' => 'catorce.jpg'
        ]);
        Photo::create([
            'real_estate_id' => 5,
            'photo' => 'quince.jpg'
        ]);
    }
}
