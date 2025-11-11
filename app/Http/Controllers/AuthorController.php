<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Faker\Guesser\Name;


class AuthorController extends Controller
{
    public function index() {
        $authors = Author::all();

        if ($authors->isEmpty()) {
          return response()->json([
            'success' => true,
            'message' => 'Resource data not found!'
          ], 200);
        }

        return response()->json([
          "success" => true,
          "messege" => "Get all resourse",
          "data" => $authors
        ], 200);
    }

        public function store(Request $request) {
          //validation
          $validator = Validator::make($request->all(),[
            'name'       =>'required|string|max:100',
            'bio'        =>'required|string',
            'birth_date' =>'required|numeric',
          ]);

          //check validator eror
          if ($validator->fails()) {
            return response()->json([
              "success" => false,
              "messege" => $validator->erors(),
            ], 422);
          }

          $author = Author::create([
            'name'       => $request->name,
            'bio'        => $request->bio,
            'birth_date' => $request->birth_date,
          ]);

          return response()->json([
            'success' => true,
            'message' => 'Resource added successfully!',
            'data'    => $author
          ]);
        }
}
