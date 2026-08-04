<?php

namespace App\Http\Controllers;

use App\Enums\TripStatus;
use App\Http\Resources\TripResource;
use App\Models\Trip;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use function Pest\Laravel\json;

class TripController extends Controller
{
    public function active(): TripResource|JsonResponse
    {
        $trip = Trip::whereStatus(TripStatus::Active)->with('route')->first();
        if (!$trip) {
            return response()->json([
                'message' => 'No viaje activo'
            ], 404);
        }

        return new TripResource($trip);


    }
}
