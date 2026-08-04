<?php

namespace Database\Seeders;

use App\Models\Route;
use App\Support\PolylineEncoder;
use Illuminate\Database\Seeder;

class RouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Puntos aproximados: Plaza Venezuela -> Av. Libertador -> Ciudad Universitaria (UCV)
        $points = [
            [10.4952, -66.8891], // Plaza Venezuela
            [10.4918, -66.8894],
            [10.4885, -66.8898],
            [10.4860, -66.8901],
            [10.4831, -66.8907], // UCV - Ciudad Universitaria
        ];

        Route::create([
            'name' => 'Plaza Venezuela - Ciudad Universitaria (UCV)',
            'polyline_encoded' => PolylineEncoder::encode($points),
            'origin_name' => 'Plaza Venezuela',
            'origin_lat' => $points[0][0],
            'origin_lng' => $points[0][1],
            'destination_name' => 'Ciudad Universitaria (UCV)',
            'destination_lat' => end($points)[0],
            'destination_lng' => end($points)[1],
        ]);

    }
}
