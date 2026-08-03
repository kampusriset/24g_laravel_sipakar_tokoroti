<?php

namespace App\Filament\Resources\KategoriProduks\Schemas;

use App\Models\KategoriProduk;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KategoriProdukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kategori')
                    ->description('Masukkan data kategori produk.')
                    ->schema([

                        TextInput::make('nama_kategori')
                            ->label('Nama Kategori')
                            ->placeholder('Contoh: Roti, Kue, Minuman')
                            ->required()
                            ->maxLength(100)
                            ->unique(
                                table: KategoriProduk::class,
                                column: 'nama_kategori',
                                ignoreRecord: true,
                            ),

                        Textarea::make('deskripsi_kategori')
                            ->label('Deskripsi')
                            ->placeholder('Deskripsi kategori (opsional)')
                            ->rows(4)
                            ->maxLength(255),

                    ])
                    ->columns(1),
            ]);
    }
}