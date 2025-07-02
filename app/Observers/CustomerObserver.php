<?php

namespace App\Observers;

use App\Models\Crypto;
use App\Models\Customer;
use App\Models\Wallet;

class CustomerObserver
{
    public function created(Customer $customer): void
    {
        $wallets = Crypto::query()
            ->select('id')
            ->get()
            ->pluck('id')
            ->map(function ($id) {
                return [
                    'crypto_id' => $id,
                ];
            });

        $customer->wallets()->createMany($wallets);
    }
}
