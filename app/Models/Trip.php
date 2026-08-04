<?php

namespace App\Models;

use App\Enums\TripStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    protected $fillable = [
        'route_id',
        'bus_plate',
        'status',
    ];

    protected $casts = [
        'status' => TripStatus::class
    ];

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function busLocations(): HasMany
    {
        return $this->hasMany(BusLocation::class);
    }
}
