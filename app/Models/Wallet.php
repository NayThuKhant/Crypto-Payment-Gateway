<?php

namespace App\Models;

use App\Casts\MoneyCast;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasUuids;

    protected $fillable = [
        'customer_id',
        'crypto_id',
        'balance',
    ];

    protected $casts = [
        'balance' => MoneyCast::class
    ];
}
