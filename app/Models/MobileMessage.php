<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MobileMessage extends Model
{
    /**
     * Mass assignable fields for driver-facing messages.
     */
    protected $fillable = [
        'title',
        'body',
        'broadcast',
        'severity',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    /**
     * Native attribute casting.
     */
    protected $casts = [
        'broadcast' => 'bool',
        'is_active' => 'bool',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Drivers explicitly assigned to this message.
     *
     * Broadcast messages may have zero recipients because they are visible
     * to all authenticated drivers automatically.
     */
    public function recipients(): BelongsToMany
    {
        return $this->belongsToMany(FakeDriver::class, 'mobile_message_recipients');
    }

    /**
     * Acknowledgement rows for this message.
     */
    public function acknowledgements(): HasMany
    {
        return $this->hasMany(MobileMessageAcknowledgement::class);
    }
}
