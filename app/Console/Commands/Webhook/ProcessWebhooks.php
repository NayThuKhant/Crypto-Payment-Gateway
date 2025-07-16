<?php

namespace App\Console\Commands\Webhook;

use App\Enums\WebhookEventStatusEnum;
use App\Jobs\SendWebhookJob;
use App\Models\WebhookEvent;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Queue;

class ProcessWebhooks extends Command
{
    protected $signature = 'app:process-webhooks';
    protected $description = 'Process webhook events';

    public function handle(): void
    {
        $delays = config('webhook.retry_delays');
        $attempts = config('webhook.max_attempts') - 1;

        WebhookEvent::where('status', WebhookEventStatusEnum::PENDING->name)
            ->where('attempts', '<', config('webhook.max_attempts'))
            ->where(function ($query) use ($delays, $attempts) {
                $query->whereNull('processed_at')
                      ->orWhere('processed_at', '<', now()->subSeconds($delays[$attempts])); // Stale processing flag
            })
            ->select(['id'])
            ->chunkById(config('webhook.batch_size'), function ($webhookEvents) {
                foreach ($webhookEvents as $webhookEvent) {
                    $this->call('app:process-webhook', [
                        'webhookId' => $webhookEvent->id,
                    ]);
                }
            });
    }
}
