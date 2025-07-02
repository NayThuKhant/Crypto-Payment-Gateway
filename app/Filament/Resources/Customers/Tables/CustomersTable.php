<?php

namespace App\Filament\Resources\Customers\Tables;

use App\Filament\FilamentTable;
use Exception;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CustomersTable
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
                TextColumn::make('app.name')
                    ->searchable()
                    ->sortable(),
                ...FilamentTable::getTimestampColumns(),
            ])
            ->filters([
                //
            ])
            ->recordActions([

            ])
            ->toolbarActions([

            ]);
    }
}
