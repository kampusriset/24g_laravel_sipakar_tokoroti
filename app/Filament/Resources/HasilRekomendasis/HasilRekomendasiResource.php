<?php

namespace App\Filament\Resources\HasilRekomendasis;

use App\Filament\Resources\HasilRekomendasis\Pages\CreateHasilRekomendasi;
use App\Filament\Resources\HasilRekomendasis\Pages\EditHasilRekomendasi;
use App\Filament\Resources\HasilRekomendasis\Pages\ListHasilRekomendasis;
use App\Filament\Resources\HasilRekomendasis\Schemas\HasilRekomendasiForm;
use App\Filament\Resources\HasilRekomendasis\Tables\HasilRekomendasisTable;
use App\Models\HasilRekomendasi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HasilRekomendasiResource extends Resource
{
    protected static ?string $model = HasilRekomendasi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?string $navigationLabel = 'Hasil Rekomendasi AI';

    protected static ?string $modelLabel = 'Hasil Rekomendasi';

    protected static ?string $pluralModelLabel = 'Hasil Rekomendasi';

    protected static ?string $recordTitleAttribute = 'id_hasil';

    public static function form(Schema $schema): Schema
    {
        return HasilRekomendasiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HasilRekomendasisTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHasilRekomendasis::route('/'),
            'create' => CreateHasilRekomendasi::route('/create'),
            'edit' => EditHasilRekomendasi::route('/{record}/edit'),
        ];
    }
}