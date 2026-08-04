<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
