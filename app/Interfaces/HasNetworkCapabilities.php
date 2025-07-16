<?php

namespace App\Interfaces;

use App\Helpers\Money;

interface HasNetworkCapabilities
{
    public function isActive(): bool;

    public function generateAddress(): array;

    public function getLastBlockNumber(): int;

    public function getTransactionFeeInMoney(string $hash): Money;

    public function getConfirmations(string $hash): int;

    public function isValidAddress(string $address): bool;

    public function getBlockTransactions(int $blockNumber): array;
}
