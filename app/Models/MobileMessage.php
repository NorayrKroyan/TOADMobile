<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MobileMessage extends Model
{
    protected $fillable = [
        'title','body','broadcast','severity','starts_at','expires_at','is_active'
    ];

    protected $casts = [
        'broadcast' => 'bool',
        'is_active' => 'bool',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function recipients(): BelongsToMany
    {
        return $this->belongsToMany(FakeDriver::class, 'mobile_message_recipients');
    }

    public function acknowledgements(): HasMany
    {
        return $this->hasMany(MobileMessageAcknowledgement::class);
    }
}
