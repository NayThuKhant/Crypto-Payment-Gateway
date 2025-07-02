<?php

namespace App\Filament\Resources\Apps\Schemas;

use Exception;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AppForm
{
    /**
     * @throws Exception
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('webhook_url')
                    ->url()
                    ->required(),
            ]);
    }
}
