<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'name',
        'company',
        'website',
        'email',
        'phone',
    ];

    public function campaignLogs()
    {
        return $this->hasMany(CampaignLog::class);
    }
}
