<?php

namespace App\Filament\Resources\Networks\Tables;

use App\Filament\FilamentTable;
use App\Models\Network;
use Exception;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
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
                ActionGroup::make([
                    Action::make('ping')
                        ->icon('heroicon-o-wifi')
                        ->label('Ping')
                        ->action(function (Network $record) {
                            $result = $record->service()->isActive();

                            Notification::make()
                                ->title($result ? 'Network is online' : 'Network check failed')
                                ->when($result,
                                    fn (Notification $notification) => $notification->success(),
                                    fn (Notification $notification) => $notification->danger()
                                )
                                ->send();
                        }),
                    Action::make('Scan Block')
                        ->icon('heroicon-o-document-magnifying-glass')
                        ->label('Scan Block')
                        ->form([
                            TextInput::make('blockNumber')
                                ->numeric()
                                ->minValue(1)
                                ->required(),
                        ])->action(function (array $data, Network $record) {
                            $blockNumber = $data['blockNumber'];
                            $jobClass = $record->getJobClass();
                            dispatch(new $jobClass($blockNumber, $record))->onQueue('blockchain_block');

                            Notification::make()
                                ->title("Block number #$blockNumber is scanned successfully, wait for the queue to be completed")
                                ->send();
                        }),
                    ]),
            ])
            ->toolbarActions([

            ]);
    }
}
