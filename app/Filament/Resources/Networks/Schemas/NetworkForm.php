<?php

namespace App\Filament\Resources\Networks\Schemas;

use App\Enums\CryptoTypeEnum;
use App\Models\Crypto;
use Exception;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class NetworkForm
{
    /**
     * @throws Exception
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('chain_id')
                    ->required()
                    ->numeric(),
                TextInput::make('node_url')
                    ->required()
                    ->url(),
                TextInput::make('confirmations_required')
                    ->required()
                    ->numeric(),
                Repeater::make('cryptos')
                    ->relationship('cryptoNetworks')
                    ->schema([
                        Select::make('crypto_id')
                            ->label('Crypto')
                            ->options(function (Get $get, $state) {
                                $selectedCryptoIds = collect($get('../../cryptos'))
                                    ->pluck('crypto_id')
                                    ->filter()
                                    ->reject(fn ($id) => $id === $state)
                                    ->unique()
                                    ->toArray();

                                $isCoinIncluded = Crypto::where('id', $selectedCryptoIds)
                                    ->where('type', CryptoTypeEnum::COIN)
                                    ->exists();

                                return Crypto::query()
                                    ->when($isCoinIncluded, function (Builder $query) {
                                        return $query->whereNot('type', CryptoTypeEnum::COIN);
                                    })
                                    ->whereNotIn('id', $selectedCryptoIds)
                                    ->pluck('name', 'id');
                            })
                            ->searchable()
                            ->preload()
                            ->live()
                            ->required(),
                        TextInput::make('contract_address')
                            ->hidden(function (Get $get) {
                                $selectedCryptoId = $get('crypto_id');

                                if (! $selectedCryptoId) {
                                    return true;
                                }

                                return Crypto::find($selectedCryptoId)->type === CryptoTypeEnum::COIN;
                            }),
                    ])
                    ->columnSpanFull()
                    ->grid(),
            ]);
    }
}
