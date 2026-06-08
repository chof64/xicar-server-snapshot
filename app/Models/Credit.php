<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;


class Credit extends Model
{
    protected $fillable = [ 
        'user_id',
    ];

    protected $attributes = [
        'balance' => 0.00,
    ];

    public function ledgers(): HasMany
    {
        return $this->hasMany(CreditLedger::class, 'credit_id');
    }

    public function add(float $amount, string $transactionType, Model $ledgerable): void
    {
        DB::transaction(function () use ($amount, $transactionType, $ledgerable) {
            $this->balance += $amount;
            $this->save();
            $this->ledgers()->create([
                'ledgerable_id' => $ledgerable->id,
                'ledgerable_type' => $ledgerable::class,
                'transaction_type' => $transactionType,
                'credit' => $amount,
                'running_balance' => $this->balance,
            ]);
        });
    }

    public function deduct(float $amount, string $transactionType, Model $ledgerable): void
    {
        DB::transaction(function () use ($amount, $transactionType, $ledgerable) {
            $this->balance -= $amount;
            $this->save();
            $this->ledgers()->create([
                'ledgerable_id' => $ledgerable->id,
                'ledgerable_type' => $ledgerable::class,
                'transaction_type' => $transactionType,
                'debit' => $amount,
                'running_balance' => $this->balance,
            ]);
        });
    }
}
