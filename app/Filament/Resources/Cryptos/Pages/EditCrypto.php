<?php

namespace App\Filament\Resources\Cryptos\Pages;

use App\Filament\Resources\Cryptos\CryptoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCrypto extends EditRecord
{
    protected static string $resource = CryptoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
