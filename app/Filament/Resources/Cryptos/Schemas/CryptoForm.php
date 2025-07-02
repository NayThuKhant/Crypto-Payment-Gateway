<?php

namespace App\Filament\Resources\Cryptos\Schemas;

use App\Enums\CryptoTypeEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CryptoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('decimals')
                    ->required()
                    ->numeric(),
                TextInput::make('symbol')
                    ->required(),
                Select::make('type')
                    ->options(CryptoTypeEnum::class)
                    ->required(),
            ]);
    }
}
