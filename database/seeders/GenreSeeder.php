<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Genre::create([
            'name' => 'Anction',
            'description' => 'Genre yang menekankan pada adegan aksi, pertempran dan kecepatan.'
        ]);
        
        Genre::create([
            'name' => 'Romance',
            'description' => 'Genre yang menekankan pada hubungan percintaan.'
        ]);

        Genre::create([
            'name' => 'fantasy',
            'description' => 'Genre yang mengeksplorasi imajinasi dan dunia tidak nyata.'
        ]);
    }
}
