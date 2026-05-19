<?php

namespace App\Filament\Resources\DetailPesanans\Pages;

use App\Filament\Resources\DetailPesanans\DetailPesananResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewDetailPesanan extends ViewRecord
{
    protected static string $resource = DetailPesananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
