<?php

namespace App\Models;

use App\Casts\MoneyCast;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
