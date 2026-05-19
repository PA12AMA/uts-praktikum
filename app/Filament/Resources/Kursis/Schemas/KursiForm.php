<?php

namespace App\Filament\Resources\Kursis\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class KursiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id_meja')
                    ->required()
                    ->numeric(),
                TextInput::make('nomor_kursi')
                    ->required()
                    ->numeric(),
                Toggle::make('kursi_panjang')
                    ->required(),
            ]);
    }
}
