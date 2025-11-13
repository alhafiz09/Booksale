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

          public function show(string $id) {
               $genre = Genre::find($id);

               if(!$genre) {
                    return response()->json([
                         'success' => false,
                         'message' => 'resource not found',
                         'data'    => $genre
                    ], 200);
               }

               return response()->json([
                    'success' => true,
                    'massage' => 'Get detail resource',
                    'data'    => $genre
               ]);

          }

          public function update(Request $request, $id){
                $genre = Genre::find($id);

           if (!$genre) {
            return response()->json([
               'success'=>false,
               'message'=>'Genre not found
               '],404);
          }

           $validator = Validator::make($request->all(), [
            'name'        => 'sometimes|required|string|max:191',
            'description' => 'nullable|string',
            ]);

           if ($validator->fails()) {
            return response()->json([
               'success'=>false,
               'message'=>$validator->errors()
           ],422);
          }

            $genre->update($request->only([ 
               'name','description'     
          ]));

          return response()->json([
               'success'=>true,
               'message'=>'Genre updated','data'=>$genre
           ]);
          }

          public function destroy($id){
           $genre = Genre::find($id);

           if (!$genre) return response()->json([
               'success'=>false,
               'message'=>'Genre not found'
          ],404);

           $genre->delete();
           return response()->json([
               'success'=>true,
               'message'=>'Genre deleted'
          ]);
    }
}