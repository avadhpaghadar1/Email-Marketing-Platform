<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'name',
        'subject',
        'body',
        'status',
        'outlook_account_id',
        'sent_count',
    ];

    public function outlookAccount()
    {
        return $this->belongsTo(OutlookAccount::class);
    }

    public function campaignLogs()
    {
        return $this->hasMany(CampaignLog::class);
    }
}
