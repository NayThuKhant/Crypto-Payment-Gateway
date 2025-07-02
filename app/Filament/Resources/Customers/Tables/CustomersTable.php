<?php

namespace App\Filament\Resources\Customers\Tables;

use App\Filament\FilamentTable;
use App\Models\Customer;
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
                TextColumn::make('balances')
                    ->getStateUsing(function (Customer $record) {
                        return $record->walletsWithBalance
                            ->map(function ($wallet) {
                                return "{$wallet->balance} <small>{$wallet->crypto->symbol}</small>";
                            })->implode(' | ');
                    })->html(),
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
