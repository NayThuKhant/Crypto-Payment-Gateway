<?php

namespace App\Console\Commands\Webhook;

use App\Enums\WebhookEventStatusEnum;
use App\Jobs\SendWebhookJob;
use App\Models\WebhookEvent;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Queue;
use Throwable;
use Symfony\Component\Console\Command\Command as CommandAlias;

class ProcessWebhook extends Command
{
    protected $signature = 'app:process-webhook {webhookId}';

    protected $description = 'Process webhook event';

    public function handle(): int
    {
        $webhookEvent = WebhookEvent::with('app')->find($this->argument('webhookId'));

        if ($webhookEvent->attempts >= config('webhook.max_attempts')) {
            return CommandAlias::SUCCESS;
        }

        try {
            SendWebhookJob::dispatch($webhookEvent)->onQueue(config('webhook.queue'));
            $webhookEvent->update(['processed_at' => now()]);
        } catch (Throwable $e) {
            $this->error("Error sending webhook: {$e->getMessage()}");

            return CommandAlias::FAILURE;
        }

        return CommandAlias::SUCCESS;
    }
}
