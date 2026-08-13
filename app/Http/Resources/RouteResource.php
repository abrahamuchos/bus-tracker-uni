<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int                                                                  $id
 * @property string                                                               $name
 * @property string                                                               $polyline_encoded
 * @property string|null                                                          $origin_name
 * @property numeric                                                              $origin_lat
 * @property numeric                                                              $origin_lng
 * @property string|null                                                          $destination_name
 * @property numeric                                                              $destination_lat
 * @property numeric                                                              $destination_lng
 * @property \Illuminate\Support\Carbon|null                                      $created_at
 * @property \Illuminate\Support\Carbon|null                                      $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Trip> $trips
 */
class RouteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'polylineEncoded' => $this->polyline_encoded,
            'origin' => [
                'name' => $this->origin_name,
                'lat' => (float)$this->origin_lat,
                'lng' => (float)$this->origin_lng,
            ],
            'destination' => [
                'name' => $this->destination_name,
                'lat' => (float)$this->destination_lat,
                'lng' => (float)$this->destination_lng
            ]
        ];
    }
}
