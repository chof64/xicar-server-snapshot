<?php

namespace App\Services;

use App\Models\CampaignRedemption;
use App\Models\CreditCampaign;
use App\Models\Auth\User;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CampaignService
{
    public function __construct(private CreditService $creditService) {}

    public function processTrigger(User $user, Model $profile, string $triggerType): array
    {
        $eligibleCampaigns = CreditCampaign::active()
            ->forTrigger($triggerType)
            ->get();
        $results = [];
        foreach ($eligibleCampaigns as $campaign) {
            $results[] = $this->redeem($user, $profile, $campaign);
        }
        return $results;
    }

    public function redeem(User $user, Model $profile, CreditCampaign $campaign): array
    {
        $userID = $user->id;
        $lockKey = "lock:campaign:{$userID}:{$campaign->id}";
        try {
            return Cache::lock($lockKey, 10)->block(3, function () use ($user, $profile, $campaign) {

                $alreadyRedeemed = CampaignRedemption::where('user_id', $user->id)
                    ->where('campaign_id', $campaign->id)
                    ->exists();
                if ($alreadyRedeemed) {
                    return [
                        'campaign_id' => $campaign->id,
                        'campaign_name' => $campaign->name,
                        'status' => 'skipped',
                        'reason' => 'Already redeemed',
                    ];
                }

                DB::transaction(function () use ($user, $profile, $campaign) {
                    $redemption = CampaignRedemption::create([
                        'user_id'     => $user->id,
                        'campaign_id' => $campaign->id,
                    ]);

                    $this->creditService->addCredit(
                        $profile,
                        $campaign->amount,
                        'campaign_reward',
                        $redemption
                    );
                });
                return [
                    'campaign_id' => $campaign->id,
                    'campaign_name' => $campaign->name,
                    'status' => 'success',
                    'amount' => $campaign->amount,
                ];
            });
        } catch (LockTimeoutException $e) {
            return [
                'campaign_id' => $campaign->id,
                'campaign_name' => $campaign->name,
                'status' => 'failed',
                'reason' => 'Lock timeout',
            ];
        }
    }
}
