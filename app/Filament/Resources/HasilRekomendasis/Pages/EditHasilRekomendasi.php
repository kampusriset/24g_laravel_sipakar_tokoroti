<?php

namespace App\Filament\Resources\HasilRekomendasis\Pages;

use App\Filament\Resources\HasilRekomendasis\HasilRekomendasiResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHasilRekomendasi extends EditRecord
{
    protected static string $resource = HasilRekomendasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
