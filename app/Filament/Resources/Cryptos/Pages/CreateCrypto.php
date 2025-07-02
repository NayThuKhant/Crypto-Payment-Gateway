<?php

namespace App\Filament\Resources\Cryptos\Pages;

use App\Filament\Resources\Cryptos\CryptoResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCrypto extends CreateRecord
{
    protected static string $resource = CryptoResource::class;
}
