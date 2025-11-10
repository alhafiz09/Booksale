<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'bio',
        'birth_date',
    ];

    // hubungan ke Book (satu penulis bisa punya banyak buku)
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
