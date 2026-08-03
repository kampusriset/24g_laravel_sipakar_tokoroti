<?php

namespace App\Filament\Resources\StokProduks;

use App\Filament\Resources\StokProduks\Pages\CreateStokProduk;
use App\Filament\Resources\StokProduks\Pages\EditStokProduk;
use App\Filament\Resources\StokProduks\Pages\ListStokProduks;
use App\Filament\Resources\StokProduks\Schemas\StokProdukForm;
use App\Filament\Resources\StokProduks\Tables\StokProduksTable;
use App\Models\StokProduk;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class StokProdukResource extends Resource
{
    protected static ?string $model = StokProduk::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static ?string $navigationLabel = 'Stok Produk';

    protected static string|UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'Stok Produk';

    protected static ?string $pluralModelLabel = 'Stok Produk';

    protected static ?string $recordTitleAttribute = 'id_stok';

    public static function form(Schema $schema): Schema
    {
        return StokProdukForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StokProduksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStokProduks::route('/'),
            'create' => CreateStokProduk::route('/create'),
            'edit' => EditStokProduk::route('/{record}/edit'),
        ];
    }
}