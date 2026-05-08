<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LlibresTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('llibres')->insert([
            [
                'titol' => 'El Quixot',
                'autor' => 'Miguel de Cervantes',
                'any_publicacio' => 1605,
                'genere' => 'Novel·la',
                'preu' => 15.50,
                'stock' => 10,
                'disponible' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titol' => '1984',
                'autor' => 'George Orwell',
                'any_publicacio' => 1949,
                'genere' => 'Ciència-ficció',
                'preu' => 12.99,
                'stock' => 25,
                'disponible' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titol' => 'Tirant lo Blanc',
                'autor' => 'Joanot Martorell',
                'any_publicacio' => 1490,
                'genere' => 'Cavalleries',
                'preu' => 18.00,
                'stock' => 5,
                'disponible' => false,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titol' => 'La plaça del Diamant',
                'autor' => 'Mercè Rodoreda',
                'any_publicacio' => 1962,
                'genere' => 'Drama',
                'preu' => 14.25,
                'stock' => 15,
                'disponible' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titol' => 'Dràcula',
                'autor' => 'Bram Stoker',
                'any_publicacio' => 1897,
                'genere' => 'Terror',
                'preu' => 10.95,
                'stock' => 20,
                'disponible' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
