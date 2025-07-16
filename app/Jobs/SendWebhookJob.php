<?php

namespace App\Jobs;

use App\Models\WebhookEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class SendWebhookJob implements ShouldQueue
{
    use Queueable, SerializesModels, InteractsWithQueue;

    public function __construct(
        private readonly WebhookEvent $webhookEvent,
        private ?string $maxAttempts = null,
    ) {
        $this->maxAttempts = $maxAttempts ?? config('webhook.max_attempts');
    }

    public function handle(): void
    {
        try {
            $payload = is_array($this->webhookEvent->payload)
                ? json_encode($this->webhookEvent->payload, JSON_THROW_ON_ERROR)
                : $this->webhookEvent->payload;

            $signature = hash_hmac('sha256', $payload, $this->webhookEvent->app->webhook_secret);

            $response = Http::withHeaders([
                config('webhook.signature_header_name') => $signature,
                'Content-Type' => 'application/json',
            ])
            ->timeout(config('webhook.timeout'))
            ->post($this->webhookEvent->app->webhook_url, $this->webhookEvent->payload);

            if ($response->successful()) {
                $this->webhookEvent->markAsSuccess();
            } else {
                $this->handleFailure();
            }
        } catch (ConnectionException) {
            $this->handleFailure();
        }
    }

    private function handleFailure(): void
    {
        $this->webhookEvent->incrementAttempts();

        if ($this->webhookEvent->attempts >= $this->maxAttempts) {
            $this->webhookEvent->markAsFailed();
        } else {
            $this->release($this->getRetryDelay());
        }
    }

    private function getRetryDelay(): int
    {
        $delays = config('webhook.retry_delays');
        $attempts = $this->webhookEvent->attempts - 1;

        return $delays[$attempts] ?? end($delays) ?? 60;
    }

    public function failed(): void
    {
        $this->handleFailure();
    }
}
