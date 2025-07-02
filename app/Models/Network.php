<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Network extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'chain_id',
        'node_url',
        'confirmations_required',
        'last_block',
    ];

    public function cryptos(): BelongsToMany
    {
        return $this->belongsToMany(Crypto::class)->withPivot('contract_address');
    }

    // https://filamentphp.com/docs/3.x/forms/fields/repeater#integrating-with-a-belongstomany-eloquent-relationship
    public function cryptoNetworks(): HasMany
    {
        return $this->hasMany(CryptoNetwork::class);
    }
}
