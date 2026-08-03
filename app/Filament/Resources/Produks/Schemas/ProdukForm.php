<?php

namespace App\Filament\Resources\Produks\Schemas;

use App\Models\Produk;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ProdukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('id_kategori')
                    ->label('Kategori')
                    ->relationship('kategori', 'nama_kategori')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('nama_produk')
                    ->required()
                    ->unique(
                        table: Produk::class,
                        column: 'nama_produk',
                        ignoreRecord: true,
                    ),

                TextInput::make('harga_jual')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                FileUpload::make('gambar')
                    ->image()
                    ->disk('public')
                    ->directory('produk'),

                Textarea::make('deskripsi')
                    ->rows(4),

            ]);
    }
}