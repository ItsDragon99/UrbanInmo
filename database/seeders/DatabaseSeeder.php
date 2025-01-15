<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Address;
use App\Models\Comment;
use App\Models\Photo;
use App\Models\RealEstate;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            UserSeeder::class
        ]);
        $this->call([
            AddressSeeder::class
        ]);

 

        $this->call([
            RealEstateSeeder::class
        ]);
        
        $this->call([
            PhotosSeeder::class
        ]);
        

        //**     */
    }
}
