<?php

namespace App\Enums;

enum NetworkTypeEnum: string
{
    case EVM = 'evm';

    public function label(): string
    {
        return match ($this) {
            self::EVM => 'EVM Chain',
        };
    }
}
