<?php

namespace App\Services;

use App\Models\CampaignRedemption;
use App\Models\CreditCampaign;
use App\Models\User;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CampaignService
{
    public static function redeemSignupReward(User $user)
    {
        $results = [];
        $eligibleCampaigns = CreditCampaign::active()->forRole($user->role)->forTrigger('signup')->get();
        foreach ($eligibleCampaigns as $campaign) {
            $results[] = static::redeem($user, $campaign);
        }

        return $results;
    }

    public static function redeemLoginReward(User $user)
    {
        $results = [];
        $eligibleCampaigns = CreditCampaign::active()->forRole($user->role)->forTrigger('login')->get();
        foreach ($eligibleCampaigns as $campaign) {
            $results[] = static::redeem($user, $campaign);
        }

        return $results;
    }

    public static function redeemDriverApprovalReward(User $user)
    {
        $results = [];
        $eligibleCampaigns = CreditCampaign::active()->forRole($user->role)->forTrigger('driver_approval')->get();
        foreach ($eligibleCampaigns as $campaign) {
            $results[] = static::redeem($user, $campaign);
        }
        
        return $results;
    }

    public static function redeem(User $user, CreditCampaign $campaign)
    {
        $userID = $user['user_id'];
        $lockKey = "lock:credit:{$userID}";

        try {
            return Cache::lock($lockKey, 10)->block(3, function () use ($user, $userID, $campaign) {
                $alreadyRedeemed = CampaignRedemption::where('user_id', $userID)
                    ->where('campaign_id', $campaign->id)
                    ->exists();

                if ($alreadyRedeemed) {
                    return [
                        'result' => 'fail',
                        'message' => 'Campaign was already redeemed',
                    ];
                }

                if ($campaign->target_role !== 'all' && $campaign->target_role !== $user->role) {
                    return [
                        'result' => 'fail',
                        'message' => 'Cannot redeem this campaign',
                    ];
                }

                DB::transaction(function () use ($user, $campaign) {
                    $redemption = CampaignRedemption::create([
                        'user_id' => $user->user_id,
                        'campaign_id' => $campaign->id,
                    ]);

                    $credit = $user->credit;

                    $credit->balance += $campaign->amount;
                    $credit->save();

                    $credit->ledgers()->create([
                        'ledgerable_id' => $redemption->id,
                        'ledgerable_type' => CampaignRedemption::class,
                        'transaction_type' => 'campaign_reward',
                        'credit' => $campaign->amount,
                        'running_balance' => $credit->balance,
                    ]);
                });

                return [
                    'result' => 'success',
                    'message' => 'Campaign redeemed',
                    'value' => $campaign->amount,
                ];
            });
        } catch (LockTimeoutException $e) {
            \Log::warning("Credit lock timeout for user {$userID} on campaign {$campaign->id}. Reward skipped.");

            return [
                'result' => 'fail',
                'message' => 'Credit lock timed out. Reward Skipped',
            ];
        }
    }
}
