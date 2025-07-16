<?php

namespace Database\Seeders;

use App\Enums\CryptoTypeEnum;
use App\Models\Crypto;
use App\Models\CryptoNetwork;
use App\Models\Network;
use Illuminate\Database\Seeder;

class CryptoAndNetworkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cryptos = [
            [
                'name' => 'Ethereum',
                'symbol' => 'ETH',
                'decimals' => 18,
                'type' => CryptoTypeEnum::COIN,
            ],
            [
                'name' => 'Paypal USD',
                'symbol' => 'PYUSD',
                'decimals' => 6,
                'type' => CryptoTypeEnum::TOKEN,
            ],
        ];

        foreach ($cryptos as $crypto) {
            Crypto::updateOrCreate(
                ['symbol' => $crypto['symbol']],
                $crypto
            );
        }

        $networks = [
            [
                'name' => 'Ethereum Sepolia',
                'chain_id' => 11155111,
                'node_url' => 'https://convincing-patient-aura.ethereum-sepolia.quiknode.pro/cf276fa80cb97046cbcbe0f6fed2612533d90fea',
                'confirmations_required' => 2,
                'cryptos' => [
                    [
                        'symbol' => 'ETH',
                    ],
                    [
                        'symbol' => 'PYUSD',
                        'contract_address' => '0xCaC524BcA292aaade2DF8A05cC58F0a65B1B3bB9',
                    ],
                ],
            ],
        ];

        foreach ($networks as $network) {
            $cryptos = $network['cryptos'];
            unset($network['cryptos']);
            Network::updateOrCreate(
                [
                    'name' => $network['name'],
                ],
                $network
            );

            foreach ($cryptos as $crypto) {
                CryptoNetwork::updateOrCreate(
                    [
                        'network_id' => Network::where('name', $network['name'])->first()->id,
                        'crypto_id' => Crypto::where('symbol', $crypto['symbol'])->first()->id,
                    ],
                    [
                        'contract_address' => $crypto['contract_address'] ?? null,
                    ]
                );
            }
        }

    }
}
