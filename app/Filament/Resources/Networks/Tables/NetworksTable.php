<?php

namespace App\Filament\Resources\Networks\Tables;

use App\Filament\FilamentTable;
use Exception;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NetworksTable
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
                TextColumn::make('chain_id')
                    ->sortable(),
                TextColumn::make('confirmations_required')
                    ->searchable()
                    ->sortable(),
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
