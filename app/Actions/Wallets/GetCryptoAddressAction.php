<?php

namespace App\Actions\Wallets;

use App\Models\Network;
use App\Models\Wallet;
use App\Models\WalletAddress;
use Exception;

class GetCryptoAddressAction
{
    /**
     * @throws Exception
     */
    public function execute(Network $network, Wallet $wallet)
    {
        // Strategy 1: Check if this wallet already has an address for this specific network
        $walletAddress = $wallet->addresses()->where('network_id', $network->id)->first();

        if (! $walletAddress) {
            // Strategy 2: Find any existing address for this customer on this network type
            $existingAddressOnSameNetworkType = WalletAddress::query()
                ->whereIn('wallet_id', function ($query) use ($wallet) {
                    $query->select('id')
                        ->from('wallets')
                        ->where('customer_id', $wallet->customer_id);
                })
                ->where('network_id', $network->id)
                ->first();

            if ($existingAddressOnSameNetworkType) {
                // Reuse the same address for this wallet-network combination
                $walletAddress = $wallet->addresses()->create([
                    'network_id' => $network->id,
                    'address' => $existingAddressOnSameNetworkType->address,
                    'private_key' => $existingAddressOnSameNetworkType->private_key,
                ]);
            }
        }

        if (! $walletAddress) {
            // Strategy 3: Generate new wallet address
            $addressData = $network->service()->generateAddress();

            $walletAddress = $wallet->addresses()->create([
                'network_id' => $network->id,
                'address' => $addressData['address'],
                'private_key' => $addressData['private_key'],
            ]);
        }

        return [
            ...$walletAddress->toArray(),
        ];
    }
}
