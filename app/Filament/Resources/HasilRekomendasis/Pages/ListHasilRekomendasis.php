<?php

namespace App\Filament\Resources\HasilRekomendasis\Pages;

use App\Filament\Resources\HasilRekomendasis\HasilRekomendasiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHasilRekomendasis extends ListRecords
{
    protected static string $resource = HasilRekomendasiResource::class;

    protected function getHeaderActions(): array
{
    return [];
}

}
