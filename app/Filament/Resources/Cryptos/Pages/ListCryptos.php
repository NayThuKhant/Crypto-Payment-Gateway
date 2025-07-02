<?php

namespace App\Filament\Resources\Cryptos\Pages;

use App\Filament\Resources\Cryptos\CryptoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCryptos extends ListRecords
{
    protected static string $resource = CryptoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
