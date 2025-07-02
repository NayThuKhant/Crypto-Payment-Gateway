<?php

namespace App\Observers;

use App\Models\Crypto;
use App\Models\Customer;

class CryptoObserver
{
    public function created(Crypto $crypto): void
    {
        $customers = Customer::query()
            ->select('id')
            ->pluck('id')
            ->map(function ($id) {
                return [
                    'customer_id' => $id,
                ];
            });

        $crypto->wallets()->createMany($customers);
    }
}
