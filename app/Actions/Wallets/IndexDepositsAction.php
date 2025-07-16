<?php

namespace App\Actions\Wallets;

use App\Models\Deposit;
use App\Models\Wallet;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class IndexDepositsAction
{
    public function execute(Wallet $wallet, ?int $perPage = null, ?int $page = null): LengthAwarePaginator|Collection
    {
        return Deposit::whereIn('wallet_address_id', $wallet->addresses()->pluck('id')->toArray())
            ->with(['walletAddress', 'walletAddress.network'])
            ->paginateOrGet($perPage, $page);
    }
}
