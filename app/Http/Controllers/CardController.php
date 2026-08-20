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
        $cards = Card::with('expansion')->get();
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
            'number' => 'required|string|max:255',
            'description' => 'required|string',
            'image_url' => 'required|string',
            'expansion_id' => 'required|integer|exists:expansions,id',
        ]);
        $card = Card::create($validatedData);
        $card->load('expansion');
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
        $card = Card::with('expansion')->find($id);
        if (!$card) {
            $response = new ApiResponseDTO(
                204,
                'Card not found'
            );
            return response()->json(
                $response->toArray(),
                204
            );
        }
        $response = new ApiResponseDTO(
            200,
            'Card retrieved successfully',
            $card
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
        $card = Card::find($id);
        if (!$card) {
            $response = new ApiResponseDTO(
                204,
                'Card not found'
            );
            return response()->json(
                $response->toArray(),
                204
            );
        }
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|string|max:255',
            'description' => 'required|string',
            'image_url' => 'required|string',
            'expansion_id' => 'required|integer|exists:expansions,id',
        ]);
        $card->update($validatedData);
        $card->load('expansion');
        $response = new ApiResponseDTO(
            200,
            'Card updated successfully',
            $card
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
        $card = Card::find($id);
        if (!$card) {
            $response = new ApiResponseDTO(
                204,
                'Card not found'
            );
            return response()->json(
                $response->toArray(),
                204
            );
        }
        $card->delete();
        $response = new ApiResponseDTO(
            200,
            'Card deleted successfully'
        );
        return response()->json(
            $response->toArray(),
            200
        );
    }
}
