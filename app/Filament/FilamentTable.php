<?php

namespace App\Filament;

use Exception;
use Filament\Tables\Columns\TextColumn;

class FilamentTable
{
    /**
     * @throws Exception
     */
    public static function getIdColumn()
    {
        return TextColumn::make('id')
            ->sortable()
            ->searchable()
            ->toggleable(isToggledHiddenByDefault: true);
    }

    /**
     * @throws Exception
     */
    public static function getBadgeColumn(string $column)
    {
        return TextColumn::make($column)
            ->sortable()
            ->badge();
    }

    /**
     * @throws Exception
     */
    public static function getTimestampColumns(): array
    {
        return [
            TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }
}
