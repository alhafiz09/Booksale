<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
     public function index(){
          $books = Book::all();
          return response()->json([
          "success" => true,
          "messege" => "Get all resourse",
          "data" => $books
        ], 200);
     }

}
