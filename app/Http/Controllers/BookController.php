<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class BookController extends Controller
{
     

      public function index() {
          $books = Book::all();

          if ($books->isEmpty()) {
               return response()->json([
                    "success" => true,
                    "message" => "Resource data not found!"
               ], 200);
          }

          return response()->json([
           'success' => true,
           'message' => 'Get all resources',
           'data' => $books,
     ]);
     } 

          public function store(Request $request) {
               //1.validator
               $validator = Validator::make($request->all(), [
                    'title'       => 'required|string|max:100',
                    'description' => 'required|string',
                    'price'       => 'required|numeric',
                    'stock'       => 'required|integer',
                    'cover_photo' => 'required|image|mimes:jpeg,jpg,png|max:2048',
                    'author_name' => 'required|exists:author,name'

               ]);

               //2. check validator eror
               if ($validator->fails()) {
                    return response()->json([
                         'success' => false,
                         'message' => $validator->erors()
                    ], 422);
               }
               //3. uploud image
               $image = $request->file('cover_photo');
               $image -> store('books', 'public');

               //4. insert data
               $book = Book::created([
                    'title'       => $request->title,
                    'description' => $request->description,
                    'price'       => $request->price,
                    'stock'       => $request->stock,
                    'cover_photo' => $image->hasName(),
                    'author_name' => $request->author_name,
               ]);

               //5. respose
               return response()->json([
                    'success' => true,
                    'message' => 'Resource added successfully!',
                    'data'    => $book

               ], 201);

          }
}