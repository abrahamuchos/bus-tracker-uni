<?php

namespace Database\Seeders;

use App\Models\Route;
use App\Support\PolylineEncoder;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class RouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * @throws FileNotFoundException
     */
    public function run(): void
    {
        // Puntos para: La California -> Plaza las Americas
        $route = $this->_getRoute('docs/maps/ruta-la-california-plaza-las-americas/Google Polyline - La California - Plaza las Americas - Sector Campo Rico -_ Caracas (6.7km).com');

        Route::create([
            'name' => 'La California - Plaza Las Américas (Campo Rico)',
//              En caso de no tener el polyline dar $points [[lat, lng], [lat, lng], ...]
//            'polyline_encoded' => PolylineEncoder::encode($points),
            'polyline_encoded' => $route['polylineEncoded'],
            'origin_name' => 'La California',
            'origin_lat' => $route['origin']['lat'],
            'origin_lng' => $route['origin']['lng'],
            'destination_name' => 'Plaza Las Américas (Campo Rico)',
            'destination_lat' => $route['destination']['lat'],
            'destination_lng' => $route['destination']['lng'],
        ]);

    }

    /**
     * @param string $path
     *
     * @return array
     * @throws FileNotFoundException
     * @throws \Exception
     */
    private function _getRoute(string $path): array
    {
        $filePath = base_path($path);
        if(!File::exists($filePath)){
            throw new \Exception('Error en Seeder, archivo no encontrado');
        }

        $polylineEncoded = trim(File::get($filePath));
        $decodedPoints = PolylineEncoder::decode($polylineEncoded);

        return [
            'polylineEncoded' => $polylineEncoded,
            'origin' => [
                'lat' => $decodedPoints[0][0],
                'lng'  => $decodedPoints[0][1]
            ],
            'destination' => [
                'lat' => end($decodedPoints)[0],
                'lng'  => end($decodedPoints)[1]
            ],
        ];
    }
}
