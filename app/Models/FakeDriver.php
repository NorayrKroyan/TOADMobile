<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class FakeDriver extends Model
{
    use HasApiTokens;

    protected $fillable = [
        'phone','pin_hash','name','is_active','last_login_at',
    ];

    protected $hidden = ['pin_hash'];

    protected $casts = [
        'is_active' => 'bool',
        'last_login_at' => 'datetime',
    ];

    public function messages(): BelongsToMany
    {
        return $this->belongsToMany(MobileMessage::class, 'mobile_message_recipients');
    }

    public function acknowledgements(): HasMany
    {
        return $this->hasMany(MobileMessageAcknowledgement::class);
    }

    public function gpsTracks(): HasMany
    {
        return $this->hasMany(GpsTrack::class);
    }
}
