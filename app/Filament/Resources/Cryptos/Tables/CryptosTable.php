<?php

namespace App\Filament\Resources\Cryptos\Tables;

use App\Filament\FilamentTable;
use Exception;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CryptosTable
{
    /**
     * @throws Exception
     */
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                FilamentTable::getIdColumn(),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('decimals')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('symbol')
                    ->searchable()
                    ->sortable(),
                FilamentTable::getBadgeColumn('type'),
                ...FilamentTable::getTimestampColumns(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([

            ]);
    }
}
