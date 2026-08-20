<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Card;

use App\DTOs\ApiResponseDTO;

class CardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $cards = Card::all();
        $response = new ApiResponseDTO(
            200,
            'Cards retrieved successfully',
            $cards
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
        //
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'expansion_id' => 'required|integer|exists:expansions,id',
        ]);
        $card = Card::create($validatedData);
        $response = new ApiResponseDTO(
            201,
            'Card created successfully',
            $card
        );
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
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
