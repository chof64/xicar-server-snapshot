<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CreditCampaign extends Model
{
    protected $fillable = [
        'name',
        'amount',
        'trigger_type',
        'starts_at',
        'ends_at',
        'remaining_redemptions',
        'is_active',
    ];

    protected $attributes = [
        'is_active' => true,
    ];

    public function scopeActive(Builder $query): Builder
    {
        $now = now();

        return $query->where('is_active', true)
            ->where(function ($q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            });
    }

    public function scopeForTrigger(Builder $query, string $trigger): Builder
    {
        return $query->where('trigger_type', $trigger);
    }

    public function hasAvailableStock(): bool
    {
        if (is_null($this->remaining_redemptions)) {
            return true;
        }
        return $this->remaining_redemptions > 0;
    }
}
