<?php

namespace App\Console\Commands;

use App\Models\Deposit;
use App\Models\WebhookEvent;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Psr\Log\LogLevel;
use Symfony\Component\Console\Command\Command as CommandAlias;
use Throwable;

class ConfirmDeposits extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:confirm-deposits';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command confirm the deposits';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        Deposit::with([
            'walletAddress.network',
            'walletAddress.wallet',
            'walletAddress.wallet.crypto',
            'walletAddress.wallet.customer',
        ])
            ->whereNull('confirmed_at')
            ->each(function (Deposit $deposit) {
                DB::beginTransaction();

                $network = $deposit->walletAddress->network;
                $service = $network->service();

                try {
                    $confirmations = $service?->getConfirmations($deposit->hash);

                    $deposit->update([
                        'confirmations' => $confirmations,
                    ]);

                    if ($confirmations >= $network->confirmations_required) {
                        $deposit->confirm();
                    }

                    WebhookEvent::create([
                        'app_id' => $deposit->walletAddress->wallet->customer->app_id,
                        'event' => 'deposit_confirmed',
                        'payload' => [
                            'deposit_id' => $deposit->id,
                            'wallet_id' => $deposit->walletAddress->wallet_id,
                            'amount' => $deposit->amount->toString(),
                            'from_address' => $deposit->from_address,
                            'hash' => $deposit->hash,
                            'created_at' => now()->toISOString(),
                        ]
                    ]);

                    DB::commit();
                } catch (Throwable $e) {
                    DB::rollBack();
                    $service?->log("Error confirming deposit $deposit->hash : {$e->getMessage()} {$e->getTraceAsString()}", LogLevel::ERROR);
                }
            });

        return CommandAlias::SUCCESS;
    }
}
