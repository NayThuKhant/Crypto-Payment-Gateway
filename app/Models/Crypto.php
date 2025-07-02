<?php

namespace App\Models;

use App\Enums\CryptoTypeEnum;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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

    public function networks(): BelongsToMany
    {
        return $this->belongsToMany(Network::class)->withPivot('contract_address');
    }
}
