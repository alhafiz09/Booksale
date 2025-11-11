<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    protected $table = 'books';

    // hubungan ke Book (satu penulis bisa punya banyak buku)
    protected $fillable = ['name', 'bio', 'birth_date'];
}
