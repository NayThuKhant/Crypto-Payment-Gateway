<?php

namespace App\Filament\Resources\Cryptos;

use App\Enums\NavigationGroupEnum;
use App\Filament\Resources\Cryptos\Pages\CreateCrypto;
use App\Filament\Resources\Cryptos\Pages\EditCrypto;
use App\Filament\Resources\Cryptos\Pages\ListCryptos;
use App\Filament\Resources\Cryptos\Schemas\CryptoForm;
use App\Filament\Resources\Cryptos\Tables\CryptosTable;
use App\Models\Crypto;
use BackedEnum;
use Exception;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CryptoResource extends Resource
{
    protected static ?string $model = Crypto::class;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroupEnum::SYSTEM;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyDollar;

    /**
     * @throws Exception
     */
    public static function form(Schema $schema): Schema
    {
        return CryptoForm::configure($schema);
    }

    /**
     * @throws Exception
     */
    public static function table(Table $table): Table
    {
        return CryptosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCryptos::route('/'),
            'create' => CreateCrypto::route('/create'),
            'edit' => EditCrypto::route('/{record}/edit'),
        ];
    }
}
