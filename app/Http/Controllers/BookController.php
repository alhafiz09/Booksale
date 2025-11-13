<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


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
                    'cover_photo' => 'required|image|mimes:jpeg,jpg,png|max:5120',
                    'author_id'   => 'required',

               ]);

               //2. check validator eror
               if ($validator->fails()) {
                   return response()->json([
                       'success' => false,
                       'message' => $validator->errors() 
                   ], 422);
               }
               //3. uploud image
               $image = $request->file('cover_photo');
               $image->store('book', 'public');


               //4. insert data
               $book = Book::created([ 
                    'title'       => $request->title,
                    'description' => $request->description,
                    'price'       => $request->price,
                    'stock'       => $request->stock,
                    'cover_photo' => $image->hashName(),
                    'author_id'   => $request->author_id,
               ]);

               //5. respose
               return response()->json([
                    'success' => true,
                    'message' => 'Resource added successfully!',
                    'data'    => $book

               ], 201);

          }

          public function show (string $id){
               $book = Book::find($id);

               if(!$book) {
                    return response()->json([
                         'success' => false,
                         'message' => 'resource not found',
                         'data'    => $book
                    ], 200);
               }

               return response()->json([
                    'success' => true,
                    'message' => 'Get Detail Resource!',
                    'data'    => $book
               ]);
          }
          //Update
          public function update(string $id, Request $request) {
               //1. mencari data
               $book = Book::find($id);
               
               if(!$book) {
                    return response()->json([
                         'success' => false,
                         'message' => 'resource not found',
                         'data'    => $book
                    ], 200);
               }    

               //2. validation data
               $validator = Validator::make($request->all(), [
                    'title'       => 'required|string|max:100',
                    'description' => 'required|string',
                    'price'       => 'required|numeric',
                    'stock'       => 'required|integer',
                    'cover_photo' => 'nullabel|image|mimes:jpeg,jpg,png|max:5120',
                    'author_id'   => 'required|exists:author,id',
               ]);

               if ($validator ->failed()) {
                    return response()->json([
                       'success' => false,
                       'message' => $validator->errors() 
                    ], 422);
               }
               //3. siapakan data yang ingin diupdate
               $data = [
                    'title'       => $request->title,
                    'description' => $request->description,
                    'price'       => $request->price,
                    'stock'       => $request->stock,
                    'cover_photo' => $request->cover_photo,
                    'author_id' => $request->author_id,
               ];

               //4. handle image (upload & delete image)
               if ($request->hasFile('cover_photo')) {
                    $iamge = $request->filr('cover_photo');
                    $image->store('books','public');

                    if ($book ->cover_photo) {
                         Storage::disk('public')->delete('books/' . $book->cover_photo);
                    }

                    $data['cover_photo'] = $image->hasName(); 
               }


               //5. update data baru ke data base
               $book->update($data);

                return response()->json([
                    'success' => true,
                    'message' => 'Resource update successfully!',
                    'data'    => $book

               ], 200);

          }
          
          //Delete
          public function destroy(string $id) {
               $book = Book::find($id);

               if(!$book) {
                    return response()->json([
                         'success' => false,
                         'message' => 'resource not found',
                         'data'    => $book
                    ], 200);
               }    

               if ($book->cover_photo) {
                    //delete from storage
                    Storage::disk('public')->delete('books/' . $book->cover_photo);  
               } 

               $book->delete();

               return response()->json([
                    'success' => true,
                    'message' => 'Delete resource successfully'
               ]);
          }
}