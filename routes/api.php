<?php

use App\Http\Controllers\BusLocationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/trips/{trip}/locations', [BusLocationController::class , 'store']);
