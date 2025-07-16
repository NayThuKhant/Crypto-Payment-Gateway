<?php

namespace App\Filament\Resources\Apps\Tables;

use App\Filament\FilamentTable;
use App\Models\App;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AppsTable
{
    /**
     * @throws \Exception
     */
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                FilamentTable::getIdColumn(),
                TextColumn::make('id')->copyable(),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                ...FilamentTable::getTimestampColumns(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('Re-Generate Secret')
                    ->label('Re-Generate Secret')
                    ->icon(Heroicon::ArrowPath)
                    ->requiresConfirmation()
                    ->action(function (Action $action, App $app) {
                        $app->reGenerateSecret();
                        Notification::make('Secret Re-Generated')
                            ->success()
                            ->title('App Secret Re-Generated, please copy it before closing this notification as it will not be shown again.')
                            ->body($app->secret)
                            ->persistent()
                            ->send();
                    }),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([

            ]);
    }
}
