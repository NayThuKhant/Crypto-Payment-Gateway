<?php

namespace App\Models;

use App\Casts\MoneyCast;
use App\Enums\TransactionTypesEnum;
use App\Helpers\Money;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    use HasUuids;

    protected $fillable = [
        'customer_id',
        'crypto_id',
        'balance',
    ];

    protected $casts = [
        'balance' => MoneyCast::class,
    ];

    public function crypto(): BelongsTo
    {
        return $this->belongsTo(Crypto::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(WalletAddress::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function deposit(Money $money, Deposit $transactionable): Transaction
    {

        $balanceBefore = $this->balance;

        $this->update([
            'balance' => $balanceBefore->add($money),
        ]);

        return $this->transactions()->create([
            'type' => TransactionTypesEnum::DEPOSIT,
            'amount' => $money,
            'wallet_balance_before' => $balanceBefore,
            'wallet_balance_after' => $this->balance,
            'transactionable_type' => get_class($transactionable),
            'transactionable_id' => $transactionable->id,
        ]);
    }
}
