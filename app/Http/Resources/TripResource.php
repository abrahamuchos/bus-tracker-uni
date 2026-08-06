<?php

namespace App\Http\Resources;

use App\Enums\TripStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int                             $id
 * @property int                             $route_id
 * @property string                          $bus_plate
 * @property TripStatus                      $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class TripResource extends JsonResource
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
            'busPlate' => $this->bus_plate,
            'status' => $this->status,
            'route' => new RouteResource($this->whenLoaded('route'))
        ];
    }
}
