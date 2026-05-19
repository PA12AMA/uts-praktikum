<?php

namespace App\Filament\Resources\DetailPesanans;

use App\Filament\Resources\DetailPesanans\Pages\CreateDetailPesanan;
use App\Filament\Resources\DetailPesanans\Pages\EditDetailPesanan;
use App\Filament\Resources\DetailPesanans\Pages\ListDetailPesanans;
use App\Filament\Resources\DetailPesanans\Pages\ViewDetailPesanan;
use App\Filament\Resources\DetailPesanans\Schemas\DetailPesananForm;
use App\Filament\Resources\DetailPesanans\Schemas\DetailPesananInfolist;
use App\Filament\Resources\DetailPesanans\Tables\DetailPesanansTable;
use App\Models\DetailPesanan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DetailPesananResource extends Resource
{
    protected static ?string $model = DetailPesanan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'id_pesanan';

    public static function form(Schema $schema): Schema
    {
        return DetailPesananForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DetailPesananInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DetailPesanansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDetailPesanans::route('/'),
            'create' => CreateDetailPesanan::route('/create'),
            'view' => ViewDetailPesanan::route('/{record}'),
            'edit' => EditDetailPesanan::route('/{record}/edit'),
        ];
    }
}
