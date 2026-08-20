<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CardController;
use App\Http\Controllers\ExpansionController;

Route::apiResource('expansions', ExpansionController::class);
Route::apiResource('cards', CardController::class);
