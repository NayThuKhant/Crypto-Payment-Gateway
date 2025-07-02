<?php

namespace App\Models;

use App\Observers\CustomerObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy(CustomerObserver::class)]
class Customer extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'app_id',
    ];

    public function app(): BelongsTo
    {
        return $this->belongsTo(App::class);
    }

    public function wallets(): Customer|HasMany
    {
        return $this->hasMany(Wallet::class);
    }

    public function walletsWithBalance(): Customer|HasMany
    {
        return $this->hasMany(Wallet::class)
            ->where('balance', '>', 0);
    }
}
