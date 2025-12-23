<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OutlookAccount extends Model
{
    protected $fillable = [
        'email',
        'password',
        'daily_limit',
        'sent_today',
        'last_used_at',
        'is_active',
    ];

    protected $casts = [
        'last_used_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function campaigns()
    {
        return $this->hasMany(Campaign::class);
    }

    public function campaignLogs()
    {
        return $this->hasMany(CampaignLog::class);
    }
}
