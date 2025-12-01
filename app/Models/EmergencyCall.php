<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmergencyCall extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'emergency_service_id',
        'call_type',
        'description',
        'latitude',
        'longitude',
        'location_address',
        'status',
        'call_started_at',
        'call_ended_at',
        'notes',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'call_started_at' => 'datetime',
        'call_ended_at' => 'datetime',
    ];

    /**
     * Get the user that made the call.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the emergency service that was called.
     */
    public function emergencyService()
    {
        return $this->belongsTo(EmergencyService::class);
    }

    /**
     * Scope to get calls by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to get calls within date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('call_started_at', [$startDate, $endDate]);
    }
}
