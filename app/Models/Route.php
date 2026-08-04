<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $polyline_encoded
 * @property string|null $origin_name
 * @property numeric $origin_lat
 * @property numeric $origin_lng
 * @property string|null $destination_name
 * @property numeric $destination_lat
 * @property numeric $destination_lng
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Trip> $trips
 * @property-read int|null $trips_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Route newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Route newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Route query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Route whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Route whereDestinationLat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Route whereDestinationLng($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Route whereDestinationName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Route whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Route whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Route whereOriginLat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Route whereOriginLng($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Route whereOriginName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Route wherePolylineEncoded($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Route whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Route extends Model
{
    protected $fillable = [
        "name",
        "polyline_encoded",
        "origin_name",
        "origin_lat",
        "origin_lng",
        "destination_name",
        "destination_lat",
        "destination_lng",
    ];

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }
}
