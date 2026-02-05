<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MobileMessageAcknowledgement extends Model
{
    protected $fillable = [
        'mobile_message_id','fake_driver_id',
        'ack_at','lat','lon','speed','direction','battery','elevation','meta'
    ];

    protected $casts = [
        'ack_at' => 'datetime',
        'meta' => 'array',
    ];
}
