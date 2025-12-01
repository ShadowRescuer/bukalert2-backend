<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmergencyService extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'description',
        'phone',
        'address',
        'latitude',
        'longitude',
        'city',
        'province',
        'is_active',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_active' => 'boolean',
    ];

    /**
     * Get the emergency calls for this service.
     */
    public function emergencyCalls()
    {
        return $this->hasMany(EmergencyCall::class);
    }

    /**
     * Get the bookmarks for this service.
     */
    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    /**
     * Scope to get only active services.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
