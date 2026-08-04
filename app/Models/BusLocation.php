<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $trip_id
 * @property numeric $lat
 * @property numeric $lng
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Trip $trip
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BusLocation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BusLocation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BusLocation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BusLocation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BusLocation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BusLocation whereLat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BusLocation whereLng($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BusLocation whereTripId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BusLocation whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class BusLocation extends Model
{
    protected $fillable = [
        'trip_id',
        'lat',
        'lng',
    ];

    protected $casts = [
      'lat' => 'decimal:7',
      'lng' => 'decimal:7',
    ];

    public  function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}
