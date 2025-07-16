<?php

namespace App\Jobs;

use App\Helpers\Money;
use App\Models\Network;
use App\Services\EVMNetworkService;
use Brick\Math\Exception\MathException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class ProcessEVMBlockJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private readonly int $blockNumber, private readonly Network $network)
    {
        //
    }

    /**
     * Execute the job.
     *
     * @throws MathException
     * @throws Throwable
     */
    public function handle(): void
    {
        /* @var $service EVMNetworkService */
        $service = $this->network->service();

        $service->log("Processing block number: $this->blockNumber is started");

        $transactions = $this->getTransactionsOfCustodialWallets();

        $transactions->each(function ($transaction) {
            ProcessBlockchainTransactionJob::dispatch(
                $this->network->id,
                $transaction['wallet_address_id'],
                $transaction['hash'],
                Money::ofEVM($transaction['amount_hex'])->toString(),
                $transaction['from'],
                $transaction['contract_address']
            )->onQueue('blockchain_transaction');
        });

        $service->log("Processing block number: $this->blockNumber is completed");
    }

    /**
     * @throws Throwable
     */
    private function getTransactionsOfCustodialWallets(): Collection
    {
        $rawTransactions = $this->network->service()->getBlockTransactions($this->blockNumber);
        $transactions = collect();

        $addresses = $this->network->walletAddresses()
            ->join('wallets', 'wallet_addresses.wallet_id', '=', 'wallets.id')
            ->join('cryptos', 'wallets.crypto_id', '=', 'cryptos.id')
            ->join('crypto_network', function ($join) {
                $join->on('cryptos.id', '=', 'crypto_network.crypto_id')
                    ->where('crypto_network.network_id', '=', $this->network->id);
            })
            ->select(
                'wallet_addresses.id as wallet_address_id',
                'crypto_network.contract_address',
                'wallet_addresses.address'
            )
            ->get()
            ->map(function ($item) {
                return [
                    'wallet_address_id' => $item->wallet_address_id,
                    'contract_address' => $item->contract_address ? Str::lower($item->contract_address) : null,
                    'address' => Str::lower($item->address),
                ];
            });

        $addresses = collect($addresses);

        foreach ($rawTransactions as $rawTransaction) {
            $hash = $rawTransaction['hash'];
            $from = Str::lower($rawTransaction['from']);

            if ($address = $addresses->where('address', Str::lower($rawTransaction['to']))->whereNull('contract_address')->first()) {
                $transactions->push([
                    'from' => $from,
                    'to' => $address['address'],
                    'hash' => $hash,
                    'amount_hex' => $rawTransaction['value'],
                    'contract_address' => null,
                    'wallet_address_id' => $address['wallet_address_id'],
                ]);

            } elseif ($this->isMethod($rawTransaction['input'], EVMNetworkService::FUNCTION_TRANSFER)) {
                $to = Str::lower('0x'.Str::substr($rawTransaction['input'], 34, 40));
                $contractAddress = Str::lower($rawTransaction['to']);

                if ($address = $addresses->where('address', $to)->where('contract_address', $contractAddress)->first()) {
                    $transactions->push([
                        'from' => $from,
                        'to' => $to,
                        'hash' => $hash,
                        'amount_hex' => Str::substr($rawTransaction['input'], 74),
                        'contract_address' => $contractAddress,
                        'wallet_address_id' => $address['wallet_address_id'],
                    ]);
                }

            }
        }

        return $transactions;
    }

    private function isMethod($rawTransactionInput, string $methodId): bool
    {
        return Str::substr($rawTransactionInput, 0, 10) === $methodId;
    }
}
