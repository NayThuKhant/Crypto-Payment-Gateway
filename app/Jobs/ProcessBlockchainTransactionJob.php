<?php

namespace App\Jobs;

use App\Helpers\Money;
use App\Models\Deposit;
use App\Models\Network;
use App\Models\WalletAddress;
use App\Services\BaseNetworkService;
use Brick\Math\Exception\MathException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Psr\Log\LogLevel;

class ProcessBlockchainTransactionJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly string $networkId,
        private readonly string $walletAddressId,
        private readonly string $hash,
        private readonly string $amountBeforeDecimal,
        private readonly ?string $from,
        private readonly ?string $contractAddress
    ) {
        //
    }

    /**
     * Execute the job.
     *
     * @throws MathException
     */
    public function handle(): void
    {
        $network = Network::findOrFail($this->networkId);
        /* @var $service BaseNetworkService */
        $service = $network?->service();

        $isDepositAlreadyProcessed = Deposit::where('hash', $this->hash)->exists();

        if ($isDepositAlreadyProcessed) {
            $service->log("TRANSACTION IS ALREADY PROCESSED, $this->networkId, $this->hash", LogLevel::WARNING);

            return;
        }

        $walletAddress = WalletAddress::where('id', $this->walletAddressId)
            ->with(['wallet', 'wallet.crypto'])
            ->firstOrFail();

        $amount = Money::ofDecimal($this->amountBeforeDecimal, $walletAddress->wallet->crypto->decimals);

        $walletAddress->deposits()->create([
            'hash' => $this->hash,
            'from_address' => $this->from,
            'amount' => $amount,
        ]);
    }
}
