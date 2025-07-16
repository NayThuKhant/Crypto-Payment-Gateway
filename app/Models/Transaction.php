<?php

namespace App\Models;

use App\Casts\MoneyCast;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Transaction extends Model
{
    use HasUuids;

    protected $fillable = [
        'wallet_id',
        'type',
        'amount',
        'wallet_balance_before',
        'wallet_balance_after',
        'transactionable_type',
        'transactionable_id',
    ];

    protected $casts = [
        'data' => 'array',
        'amount' => MoneyCast::class,
        'wallet_balance_before' => MoneyCast::class,
        'wallet_balance_after' => MoneyCast::class,
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function transactionable(): MorphTo
    {
        return $this->morphTo();
    }
}
