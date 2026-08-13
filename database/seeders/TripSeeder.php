<?php

namespace Database\Seeders;

use App\Models\Route;
use App\Models\Trip;
use Illuminate\Database\Seeder;

class TripSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $route = Route::first();

        Trip::create([
            'route_id' => $route->id,
            'bus_plate' => 'AB123CD',
            'status' => 'active',
        ]);
    }
}
