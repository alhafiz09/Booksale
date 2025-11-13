<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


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
        public function show(string $id) {
               $author = Author::find($id);

               if(!$author) {
                    return response()->json([
                         'success' => false,
                         'message' => 'resource not found',
                         'data'    => $author
                    ], 200);
               }

               return response()->json([
                    'success' => true,
                    'massage' => 'Get detail resource',
                    'data'    => $author
               ]);

          }

          public function update(Request $request, $id)
    {
        $author = Author::find($id);
        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Author not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'       => 'sometimes|required|string|max:191',
            'bio'        => 'nullable|string',
            'birth_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $author->update($request->only(['name','bio','birth_date']));

        return response()->json([
            'success' => true,
            'message' => 'Author updated',
            'data' => $author
        ]);
    }

    public function destroy($id)
    {
        $author = Author::find($id);
        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Author not found'
            ], 404);
        }

        $author->delete();

        return response()->json([
            'success' => true,
            'message' => 'Author deleted'
        ]);
    }
}
