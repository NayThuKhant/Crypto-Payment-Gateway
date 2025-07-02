<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CryptoNetwork extends Pivot
{
    use HasUuids;

    protected $fillable = [
        'crypto_id',
        'network_id',
        'contract_address',
    ];
}
