<?php

namespace App\Models;

use App\Casts\MoneyCast;
use Exception;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Throwable;

class Deposit extends Model
{
    use HasUuids;

    protected $fillable = [
        'wallet_address_id',
        'hash',
        'from_address',
        'amount',
        'confirmations',
        'confirmed_at',
    ];

    protected $casts = [
        'amount' => MoneyCast::class,
        'confirmed_at' => 'datetime',
    ];

    public function walletAddress(): BelongsTo
    {
        return $this->belongsTo(WalletAddress::class);
    }

    /**
     * @throws Exception
     * @throws Throwable
     */
    public function confirm(): void
    {
        $wallet = $this->walletAddress->wallet;
        $wallet->lockForUpdate();

        $wallet->deposit($this->amount, $this);

        $this->update([
            'confirmed_at' => now(),
        ]);
    }
}
