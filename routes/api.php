<?php

use App\Http\Controllers\BusLocationController;
use App\Http\Controllers\TripController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/trips/{trip}/locations', [BusLocationController::class , 'store']);

//Trips
Route::get('/trips/active', [TripController::class, 'active']);
