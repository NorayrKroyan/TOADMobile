<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class FakeDriver extends Model
{
    use HasApiTokens;

    /**
     * Mass assignable fields.
     *
     * These are the driver identity/authentication fields used by the mobile API.
     */
    protected $fillable = [
        'phone',
        'pin_hash',
        'name',
        'is_active',
        'last_login_at',
    ];

    /**
     * Hidden fields when model is serialized to JSON.
     *
     * pin_hash must never be exposed in API responses.
     */
    protected $hidden = ['pin_hash'];

    /**
     * Native attribute casting.
     */
    protected $casts = [
        'is_active' => 'bool',
        'last_login_at' => 'datetime',
    ];

    /**
     * Many-to-many relationship to targeted messages.
     *
     * This uses the mobile_message_recipients pivot table.
     * Broadcast messages do not need a pivot record.
     */
    public function messages(): BelongsToMany
    {
        return $this->belongsToMany(MobileMessage::class, 'mobile_message_recipients');
    }

    /**
     * One fake driver can acknowledge many messages.
     */
    public function acknowledgements(): HasMany
    {
        return $this->hasMany(MobileMessageAcknowledgement::class);
    }

    /**
     * One fake driver can submit many GPS points.
     */
    public function gpsTracks(): HasMany
    {
        return $this->hasMany(GpsTrack::class);
    }
}
