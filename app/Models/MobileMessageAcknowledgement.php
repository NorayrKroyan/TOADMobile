<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MobileMessageAcknowledgement extends Model
{
    /**
     * Mass assignable fields for message acknowledgement.
     *
     * The table stores:
     * - which message was acknowledged
     * - which driver acknowledged it
     * - when it happened
     * - optional telemetry metadata captured at acknowledgement time
     */
    protected $fillable = [
        'mobile_message_id',
        'fake_driver_id',
        'ack_at',
        'lat',
        'lon',
        'speed',
        'direction',
        'battery',
        'elevation',
        'meta',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'ack_at' => 'datetime',
        'meta' => 'array',
    ];
}
