<?php

namespace App\Filament\Resources\Mejas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MejaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nomor_meja')
                    ->required()
                    ->numeric(),
                TextInput::make('kapasitas')
                    ->required()
                    ->numeric(),
            ]);
    }
}
