<?php

namespace App\Services;

use App\Models\Credit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreditService
{
    public function addCredit(Model $profile, float $amount, string $transactionType, Model $ledgerable): Credit
    {
        $amount = round($amount, 2);

        return DB::transaction(function () use ($profile, $amount, $transactionType, $ledgerable) {
            $credit = Credit::where('creditable_type', $profile::class)
                ->where('creditable_id', $profile->id)
                ->lockForUpdate()
                ->firstOrCreate([
                    'creditable_type' => $profile::class,
                    'creditable_id'   => $profile->id,
                ]);

            $credit->balance = round($credit->balance + $amount, 2);
            $credit->save();

            $credit->ledgers()->create([
                'ledgerable_id'   => $ledgerable->getKey(),
                'ledgerable_type' => $ledgerable::class,
                'transaction_type' => $transactionType,
                'credit'           => $amount,
                'running_balance'  => $credit->balance,
            ]);

            return $credit;
        });
    }
    
    public function deductCredit(Model $profile, float $amount, string $transactionType, Model $ledgerable): Credit
    {
        $amount = round($amount, 2);

        return DB::transaction(function () use ($profile, $amount, $transactionType, $ledgerable) {
            $credit = Credit::where('creditable_type', $profile::class)
                ->where('creditable_id', $profile->id)
                ->lockForUpdate()
                ->first();

            if (!$credit) {
                throw new \InvalidArgumentException("Credit account not found for profile.");
            }

            $credit->balance = round($credit->balance - $amount, 2);
            $credit->save();

            $credit->ledgers()->create([
                'ledgerable_id'   => $ledgerable->getKey(),
                'ledgerable_type' => $ledgerable::class,
                'transaction_type' => $transactionType,
                'debit'            => $amount,
                'running_balance'  => $credit->balance,
            ]);

            return $credit;
        });
    }
}