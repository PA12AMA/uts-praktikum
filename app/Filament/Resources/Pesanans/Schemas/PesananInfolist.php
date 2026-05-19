<?php

namespace App\Filament\Resources\Pesanans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PesananInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id_pelanggan')
                    ->numeric(),
                TextEntry::make('id_meja')
                    ->numeric(),
                TextEntry::make('tanggal')
                    ->date(),
                TextEntry::make('total_harga')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
