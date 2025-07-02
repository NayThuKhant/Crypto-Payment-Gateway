<?php

namespace App\Filament\Resources\Networks;

use App\Enums\NavigationGroupEnum;
use App\Filament\Resources\Networks\Pages\CreateNetwork;
use App\Filament\Resources\Networks\Pages\EditNetwork;
use App\Filament\Resources\Networks\Pages\ListNetworks;
use App\Filament\Resources\Networks\Schemas\NetworkForm;
use App\Filament\Resources\Networks\Tables\NetworksTable;
use App\Models\Network;
use BackedEnum;
use Exception;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class NetworkResource extends Resource
{
    protected static ?string $model = Network::class;

    protected static string|UnitEnum|null $navigationGroup = NavigationGroupEnum::SYSTEM;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAlt;

    /**
     * @throws Exception
     */
    public static function form(Schema $schema): Schema
    {
        return NetworkForm::configure($schema);
    }

    /**
     * @throws Exception
     */
    public static function table(Table $table): Table
    {
        return NetworksTable::configure($table);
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
            'index' => ListNetworks::route('/'),
            'create' => CreateNetwork::route('/create'),
            'edit' => EditNetwork::route('/{record}/edit'),
        ];
    }
}
