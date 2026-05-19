<?php

namespace App\Filament\Resources\DetailPesanans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DetailPesananForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id_pesanan')
                    ->required()
                    ->numeric(),
                TextInput::make('id_menu')
                    ->required()
                    ->numeric(),
                TextInput::make('jumlah')
                    ->required()
                    ->numeric(),
                TextInput::make('subtotal')
                    ->required()
                    ->numeric(),
            ]);
    }
}
