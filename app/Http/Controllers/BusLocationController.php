<?php

namespace App\Http\Controllers;

use App\Events\BusLocationUpdated;
use App\Http\Requests\BusLocationRequest;
use App\Models\BusLocation;
use App\Models\Trip;

class BusLocationController extends Controller
{
    public function store(BusLocationRequest $request, Trip $trip): void
    {
        $location = new BusLocation([
           'trip_id' => $trip->id,
           'lat' => $request->lat,
           'lng' => $request->lng
        ]);

        broadcast(new BusLocationUpdated($location));

        $lastSaved = BusLocation::where('trip_id', $trip->id)->latest('created_at')->first();

        //Validamos que tengamos 30 segundos de diferencia
        $shouldPersist = !$lastSaved || $lastSaved->created_at->diffInSeconds(now()) >= 30;

        if($shouldPersist){
            $location->save();
        }
    }
}
