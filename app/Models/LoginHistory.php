<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Jenssegers\Agent\Agent;

class LoginHistory extends Model
{
    protected $fillable = [
        'user_id',
        'ip_address',
        'user_agent',
        'device_type',
        'browser',
        'platform',
        'location',
        'is_successful',
        'login_at',
        'logout_at'
    ];

    protected $casts = [
        'is_successful' => 'boolean',
        'login_at' => 'datetime',
        'logout_at' => 'datetime'
    ];

    /**
     * Get the user that owns the login history.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Set the user agent attribute and parse device info.
     */
    public function setUserAgentAttribute($value)
    {
        $this->attributes['user_agent'] = $value;
        
        if ($value) {
            $agent = new Agent();
            $agent->setUserAgent($value);
            
            $this->attributes['device_type'] = $agent->deviceType();
            $this->attributes['browser'] = $agent->browser();
            $this->attributes['platform'] = $agent->platform();
            
            // Optional: Add location lookup here if you have a service
            $this->attributes['location'] = 'Local'; // Default
        }
    }
}