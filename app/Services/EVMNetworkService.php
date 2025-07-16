<?php

namespace App\Services;

use App\Helpers\Money;
use App\Models\Network;
use Error;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use kornrunner\Ethereum\Address;
use kornrunner\Ethereum\Transaction as ETHRawTransaction;
use Throwable;

class EVMNetworkService extends BaseNetworkService
{
    const string METHOD_BLOCK_NUMBER = 'eth_blockNumber';

    const string METHOD_GET_ACCOUNT_BALANCE = 'eth_getBalance';

    const string METHOD_GET_BLOCK_BY_NUMBER = 'eth_getBlockByNumber';

    const string METHOD_GET_TRANSACTION_RECEIPT = 'eth_getTransactionReceipt';

    const string METHOD_GET_ESTIMATED_GAS = 'eth_estimateGas';

    const string METHOD_ETH_CALL = 'eth_call';

    const string METHOD_SEND_RAW_TRANSACTION = 'eth_sendRawTransaction';

    const string FUNCTION_TRANSFER = '0xa9059cbb';

    const string FUNCTION_BATCH_TRANSFER_ERC_20 = '0xe6930a22';

    const string FUNCTION_BALANCE_OF = '0x70a08231';

    const string TRANSFER_EVENT_SIGNATURE = '0xddf252ad1be2c89b69c2b068fc378daa952ba7f163c4a11628f55a4df523b3ef';

    const int GAS_PRICE_MULTIPLIER = 2;

    public function __construct(Network $network)
    {
        parent::__construct($network);
    }

    /**
     * @throws Throwable
     */
    public function isActive(): bool
    {
        return (bool) $this->getLastBlockNumber();
    }

    /**
     * @throws Exception
     */
    public function generateAddress(): array
    {
        $wallet = new Address;

        return [
            'address' => '0x'.$wallet->get(),
            'private_key' => '0x'.$wallet->getPrivateKey(),
        ];
    }

    public function isValidAddress(string $address): bool
    {
        if (! preg_match('/^0x[a-fA-F0-9]{40}$/', $address)) {
            return false;
        }

        return true;
    }

    /**
     * @throws Throwable
     */
    public function getLastBlockNumber(): int
    {
        $blockNumberHex = $this->execute(self::METHOD_BLOCK_NUMBER);

        return (int) Money::ofEVM($blockNumberHex)->toString();
    }

    /**
     * @throws Throwable
     */
    public function getBlockTransactions(int $blockNumber): array
    {
        return $this->execute(self::METHOD_GET_BLOCK_BY_NUMBER, [Money::of($blockNumber)->toEVM(), true])['transactions'] ?? [];
    }

    /**
     * @throws Throwable
     */
    public function getTransactionReceipt(string $hash)
    {
        return $this->execute(self::METHOD_GET_TRANSACTION_RECEIPT, [$hash]);
    }

    /**
     * @throws Throwable
     */
    public function getAccountBalance(string $address): string
    {
        return $this->execute(self::METHOD_GET_ACCOUNT_BALANCE, [$address, 'latest']);
    }

    /**
     * @throws Throwable
     */
    public function getTokenBalance(string $address, string $contractAddress)
    {
        return $this->execute(self::METHOD_ETH_CALL, [
            [
                'to' => $contractAddress,
                'data' => self::FUNCTION_BALANCE_OF.str_pad(str_replace('0x', '', $address), 64, '0', STR_PAD_LEFT),
            ],
            'latest',
        ]);
    }

    /**
     * @throws Throwable
     */
    public function getGasPrice(): string
    {
        $gasPriceHex = $this->execute('eth_gasPrice');
        $gasPrice = Money::ofEVM($gasPriceHex);

        return $gasPrice->multiply(self::GAS_PRICE_MULTIPLIER)->toEVM();
    }

    /**
     * @throws Throwable
     */
    public function getGasLimit(string $from, string $to, string $amountHex, ?string $contractAddress = null): string
    {
        $params = [
            'from' => $from,
        ];

        if ($contractAddress) {
            // Pad the 'to' address and the transfer amount for token transfers
            $paddedTo = str_pad(strtolower(ltrim($to, '0x')), 64, '0', STR_PAD_LEFT);
            $paddedAmount = str_pad(ltrim($amountHex, '0x'), 64, '0', STR_PAD_LEFT);

            // For token transfers, set the contract address and data
            $params['to'] = $contractAddress;
            $params['data'] = self::FUNCTION_TRANSFER.$paddedTo.$paddedAmount;
        } else {
            // For ETH transfers, set the 'to' address and the value
            $params['to'] = $to;
            $params['value'] = '0x'.ltrim($amountHex, '0x');
        }

        return $this->execute(self::METHOD_GET_ESTIMATED_GAS, [$params]);
    }

    /**
     * @throws Throwable
     */
    public function getTransactionFeeByHash(string $hash): string
    {
        $transaction = $this->getTransactionReceipt($hash);

        if (! $transaction) {
            throw new Error('Transaction not found');
        }

        $gasUsed = Money::ofEVM($transaction['gasUsed']);
        $gasPrice = Money::ofEVM($transaction['effectiveGasPrice']);

        return $gasUsed->multiply($gasPrice)->toEVM();
    }

    /**
     * @throws Throwable
     */
    public function getTransactionFeeInMoney(string $hash): Money
    {
        return Money::ofEVM($this->getTransactionFeeByHash($hash));
    }

    /**
     * @throws Throwable
     */
    public function getConfirmations(string $hash): int
    {
        $receipt = $this->getTransactionReceipt($hash);
        $txBlockNumber = (int) Money::ofEVM($receipt['blockNumber'])->toString();
        $lastBlockNumber = $this->getLastBlockNumber();

        return $lastBlockNumber - $txBlockNumber;
    }

    /**
     * @throws Throwable
     */
    public function transfer(
        string $from,
        string $privateKey,
        string $to,
        string $amountHex,
        string $gasPriceHex,
        string $gasLimitHex,
        ?string $contractAddress = null
    ) {
        $hexTxCount = $this->execute('eth_getTransactionCount', [$from, 'pending']);
        $nonce = Money::ofEVM($hexTxCount)->toString();

        $toAddress = $contractAddress ?: $to;
        $value = $amountHex;
        $data = '';

        if ($contractAddress) {
            $paddedTo = str_pad(strtolower(ltrim($to, '0x')), 64, '0', STR_PAD_LEFT);
            $paddedAmount = str_pad(ltrim($amountHex, '0x'), 64, '0', STR_PAD_LEFT);
            $data = self::FUNCTION_TRANSFER.$paddedTo.$paddedAmount;
            $value = '0x0';
        }

        $transaction = new ETHRawTransaction(
            '0x'.dechex($nonce),
            $gasPriceHex,
            $gasLimitHex,
            $toAddress,
            $value,
            $data
        );

        $signedTx = '0x'.$transaction->getRaw(Str::substr($privateKey, 2), $this->network->chain_id);

        return $this->execute(self::METHOD_SEND_RAW_TRANSACTION, [$signedTx]);
    }

    /**
     * @throws Throwable
     */
    private function execute(string $method, array $params = [])
    {
        try {
            $response = Http::post($this->network->node_url, [
                'jsonrpc' => '2.0',
                'method' => $method,
                'params' => $params,
                'id' => 1,
            ]);

            $result = $response->json('result');
            if (isset($response->json()['error'])) {
                throw new \RuntimeException(
                    $response->json()['error']['message'],
                    $response->json()['error']['code'],
                );
            }

            return $result;
        } catch (Throwable $e) {
            return $this->handleException($e, $method.' '.json_encode($params));
        }
    }
}
