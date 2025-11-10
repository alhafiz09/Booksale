<?php

namespace App\Http\Controllers;

use App\Models\Author;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();
        return response()->json([
          "success" => true,
          "messege" => "Get all resourse",
          "data" => $authors
        ], 200);
    }
}
