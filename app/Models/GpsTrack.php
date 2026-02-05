<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GpsTrack extends Model
{
    protected $fillable = [
        'fake_driver_id','fix_at','lat','lon','speed','direction','battery','elevation','raw'
    ];

    protected $casts = [
        'fix_at' => 'datetime',
        'raw' => 'array',
    ];
}
