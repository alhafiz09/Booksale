<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
//use Illuminate\Support\Facades\Storage;
class AuthorController extends Controller
{
    // GET /api/authors
    public function index()
    {
        $authors = Author::all();

        if ($authors->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'No authors found',
                'data'    => []
            ], 200);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get all authors',
            'data'    => $authors
        ], 200);
    }

    // POST /api/authors
    public function store(Request $request)
    {
        // basic validation (birth_date handled manually below)
        $validator = Validator::make($request->all(), [
            'name'       => 'required|string|max:100',
            'bio'        => 'nullable|string',
            'birth_date' => 'nullable', // we'll validate/parse manually
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // Process birth_date: accept YYYY-MM-DD, parseable string, or numeric age
        $birthDateValue = $request->input('birth_date');
        $birth_date = null;

        if (!is_null($birthDateValue) && $birthDateValue !== '') {
            // numeric -> treat as age (years)
            if (is_numeric($birthDateValue)) {
                $age = (int) $birthDateValue;
                // set to 1st Jan of birth year (or adjust per preference)
                $birth_date = Carbon::now()->subYears($age)->format('Y-m-d');
            } else {
                // try parse flexible date strings
                try {
                    $birth_date = Carbon::parse($birthDateValue)->format('Y-m-d');
                } catch (\Exception $e) {
                    return response()->json([
                        'success' => false,
                        'message' => ['birth_date' => ['The birth date field must be a valid date or numeric age.']]
                    ], 422);
                }
            }
        }

        // create author
        $author = Author::create([
            'name'       => $request->input('name'),
            'bio'        => $request->input('bio'),
            'birth_date' => $birth_date,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Author created successfully',
            'data'    => $author
        ], 201);
    }

    // GET /api/authors/{id}
    public function show($id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Author not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get author detail',
            'data'    => $author
        ], 200);
    }

    // PUT/PATCH /api/authors/{id}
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
            'birth_date' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // handle birth_date same as store()
        $birthDateValue = $request->input('birth_date');
        $birth_date = $author->birth_date; // keep existing if not provided

        if ($request->has('birth_date')) {
            if ($birthDateValue === null || $birthDateValue === '') {
                $birth_date = null;
            } else {
                if (is_numeric($birthDateValue)) {
                    $age = (int) $birthDateValue;
                    $birth_date = Carbon::now()->subYears($age)->format('Y-m-d');
                } else {
                    try {
                        $birth_date = Carbon::parse($birthDateValue)->format('Y-m-d');
                    } catch (\Exception $e) {
                        return response()->json([
                            'success' => false,
                            'message' => ['birth_date' => ['The birth date field must be a valid date or numeric age.']]
                        ], 422);
                    }
                }
            }
        }

        // update fields
        $author->update([
            'name' => $request->input('name', $author->name),
            'bio' => $request->input('bio', $author->bio),
            'birth_date' => $birth_date,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Author updated successfully',
            'data' => $author
        ], 200);
    }

    // DELETE /api/authors/{id}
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
            'message' => 'Author deleted successfully'
        ], 200);
    }
}
