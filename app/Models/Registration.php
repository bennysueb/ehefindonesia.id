<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\User;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'user_id',
        'name',
        'email',
        'phone_number',
        'data', // <-- 'data' tetap ada untuk field kustom
        'checked_in_at',
        'attendance_type',
        'rfid_registered_at',
    ];

    protected $casts = [
        'checked_in_at' => 'datetime',
        'rfid_registered_at' => 'datetime',
        'data' => 'array',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::creating(function ($registration) {
            $registration->uuid = Str::uuid();
        });
    }

    public function checkinLogs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CheckinLog::class);
    }
    
    /**
     * Get all of the broadcast histories for the registration.
     */
    public function broadcastHistories(): HasMany
    {
        return $this->hasMany(BroadcastHistory::class);
    }
}
