<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;
use App\Services\CampaignService as Campaign;
use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Model;
use App\Models\CreditCampaign;

/**
 * @method static array processTrigger(User $user, Model $profile, string $triggerType)
 * @method static array redeem(User $user, Model $profile, CreditCampaign $campaign)
 * 
 * @see \App\Services\CampaignService
 */
class CampaignService extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return Campaign::class;
    }
}
