<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        Author::create([
            'name' => 'Pramoedya Ananta Toer',
            'bio' => 'Sastrawan besar Indonesia, penulis Tetralogi Buru.',
            'birth_date' => '1925-02-06',
        ]);

        Author::create([
            'name' => 'Andrea Hirata',
            'bio' => 'Penulis novel Laskar Pelangi dari Belitung.',
            'birth_date' => '1967-10-24',
        ]);

        Author::create([
            'name' => 'Tere Liye',
            'bio' => 'Penulis buku-buku best seller Indonesia.',
            'birth_date' => '1979-05-21',
        ]);

        Author::create([
            'name' => 'Dewi Lestari',
            'bio' => 'Penulis dan musisi Indonesia, dikenal lewat Supernova.',
            'birth_date' => '1976-01-20',
        ]);

        Author::create([
            'name' => 'Ahmad Fuadi',
            'bio' => 'Penulis Negeri 5 Menara, seorang jurnalis dan aktivis.',
            'birth_date' => '1972-12-30',
        ]);
    }
}
