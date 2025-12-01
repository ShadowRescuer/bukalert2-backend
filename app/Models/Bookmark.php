<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bookmark extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'emergency_service_id',
        'custom_name',
        'notes',
    ];

    /**
     * Get the user that owns the bookmark.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the emergency service that is bookmarked.
     */
    public function emergencyService()
    {
        return $this->belongsTo(EmergencyService::class);
    }
}
