<?php

namespace App\Models;

use App\Enums\WebhookEventStatusEnum;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebhookEvent extends Model
{
    use HasUuids;

    protected $fillable = [
        'app_id',
        'event',
        'status',
        'payload',
        'attempts',
        'last_attempted_at',
        'processed_at'
    ];

    protected $casts = [
        'payload' => 'array',
        'attempts' => 'integer',
        'last_attempted_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => WebhookEventStatusEnum::PENDING->name,
        'attempts' => 0,
    ];

    public function app(): BelongsTo
    {
        return $this->belongsTo(App::class);
    }

    public function markAsSuccess(): void
    {
        $this->status = WebhookEventStatusEnum::SUCCESS->name;
        $this->processed_at = null;
        $this->save();
    }

    public function markAsFailed(): void
    {
        $this->status = WebhookEventStatusEnum::FAILED->name;
        $this->processed_at = null;
        $this->save();
    }

    public function incrementAttempts(): void
    {
        ++$this->attempts;
        $this->last_attempted_at = now();
        $this->save();
    }
}
