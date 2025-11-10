<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::create([
            'title' => 'Pulang',
            'description' => 'Petualangan seorang pemuda yang kembali ke desa kelahirannya.',
            'author_name' => 'S. Penulis',
            'price' => 40000,
            'stock' => 15,
            'cover_photo' => 'pulang.jpg'
        ]);

        Book::create([
            'title' => 'Laskar Pelangi',
            'description' => 'Kisah inspiratif pendidikan di Belitung.',
            'author_name' => 'Andrea Hirata',
            'price' => 85000,
            'stock' => 8,
            'cover_photo' => 'laskar_pelangi.jpg'
        ]);

        Book::create([
            'title' => 'Buku Ajaib',
            'description' => 'Kumpulan cerita pendek.',
            'author_name' => 'Tere Liye',
            'price' => 70000,
            'stock' => 12,
            'cover_photo' => 'buku_ajaib.jpg'
        ]);

        Book::create([
            'title' => 'Jejak Langkah',
            'description' => 'Novel kontemporer.',
            'author_name' => 'Andrea Taufic',
            'price' => 95000,
            'stock' => 5,
            'cover_photo' => 'jejak_langkah.jpg'
        ]);

        Book::create([
            'title' => 'Dongeng Malam',
            'description' => 'Cerita anak-anak.',
            'author_name' => 'Siti Nurjanah',
            'price' => 40000,
            'stock' => 20,
            'cover_photo' => 'dongeng_malam.jpg'
        ]);
    }
}
