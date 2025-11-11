<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class GenreController extends Controller
{
     public function index() {
      $genres = Genre::all();

        if ($genres->isEmpty()) {
               return response()->json([
                    "success" => true,
                    "message" => "Resource data not found!"
               ], 200);
          }

        return response()->json([
          "success" => true,
          "messege" => "Get all resourse",
          "data" => $genres
        ]);
     }
          public function store(Request $request) {
               //1.validator
               $validator = Validator::make($request->all(), [
                    'name'        => 'required|string|max:100',
                    'description' => 'required|string',
               ]);

               if ($validator->fails()) {
                    return response()->json([
                         'success' => false,
                         'message' => $validator->erors()
                    ], 422);
               }

               $genre = Genre::created([
                    'name'        => $request->name,
                    'description' => $request->description,
               ]);

               return response()->json([
                    'success' => true,
                    'message' => 'Resource added successfully!',
                    'data'    => $genre

               ], 201);
          }
}