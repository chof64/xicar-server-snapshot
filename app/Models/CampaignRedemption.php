<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignRedemption extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'campaign_id',
    ];
}
