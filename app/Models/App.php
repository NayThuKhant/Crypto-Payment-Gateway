<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class App extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'secret',
        'webhook_url',
    ];

    protected $casts = [
        'secret' => 'encrypted',
    ];

    protected $hidden = [
        'secret',
    ];

    public function customers(): HasMany|App
    {
        return $this->hasMany(Customer::class);
    }

    public function reGenerateSecret(): bool
    {
        return $this->update([
            'secret' => Str::random(64),
        ]);
    }
}
