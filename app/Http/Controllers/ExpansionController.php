<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expansion;
use App\DTOs\ApiResponseDTO;

class ExpansionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $expansions = Expansion::all();
        $response = new ApiResponseDTO(
            200,
            'Expansions retrieved successfully',
            $expansions
        );
        return response()->json(
            $response->toArray(),
            200
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validate
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'year' => 'required|date',
            'numbercard' => 'required|string|max:255',
        ]);

        //create
        $expansion = Expansion::create($validatedData);
        //construct response
        $response = new ApiResponseDTO(
            201,
            'Expansion created successfully',
            $expansion
        );

        //return response
        return response()->json(
            $response->toArray(),
            201
        );

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $expansion = Expansion::findOrFail($id);

        if (!$expansion) {
            $response = new ApiResponseDTO(
                204,
                'Expansion not found'
            );
            return response()->json(
                $response->toArray(),
                204
            );
        }

        $response = new ApiResponseDTO(
            200,
            'Expansion retrieved successfully',
            $expansion
        );
        return response()->json(
            $response->toArray(),
            200
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $expansion = Expansion::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'year' => 'required|date',
            'numbercard' => 'required|string|max:255',
        ]);

        $expansion->update($validatedData);

        $response = new ApiResponseDTO(
            200,
            'Expansion updated successfully',
            $expansion
        );

        return response()->json(
            $response->toArray(),
            200
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $expansion = Expansion::findOrFail($id);

        if (!$expansion) {
            $response = new ApiResponseDTO(
                204,
                'Expansion not found'
            );
            return response()->json(
                $response->toArray(),
                204
            );
        }

        $expansion->delete();

        $response = new ApiResponseDTO(
            200,
            'Expansion deleted successfully'
        );
        return response()->json(
            $response->toArray(),
            200
        );
    }
}
