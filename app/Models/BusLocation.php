<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
