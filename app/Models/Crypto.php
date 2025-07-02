<?php

namespace App\Models;

use App\Enums\CryptoTypeEnum;
use App\Observers\CryptoObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy(CryptoObserver::class)]
class Crypto extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'decimals',
        'symbol',
        'type',
    ];

    protected $casts = [
        'decimals' => 'integer',
        'type' => CryptoTypeEnum::class,
    ];

    public function wallets(): Crypto|HasMany
    {
        return $this->hasMany(Wallet::class);
    }

    public function networks(): BelongsToMany
    {
        return $this->belongsToMany(Network::class)->withPivot('contract_address');
    }
}
