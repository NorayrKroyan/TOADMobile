<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GpsTrack extends Model
{
    /**
     * Mass assignable fields for GPS ingestion.
     */
    protected $fillable = [
        'fake_driver_id',
        'fix_at',
        'lat',
        'lon',
        'speed',
        'direction',
        'battery',
        'elevation',
        'raw',
    ];

    /**
     * Attribute casting.
     *
     * - fix_at is stored as a datetime
     * - raw is stored as JSON and returned as an array
     */
    protected $casts = [
        'fix_at' => 'datetime',
        'raw' => 'array',
    ];
}
