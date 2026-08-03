<?php

namespace App\Filament\Resources\HasilRekomendasis\Schemas;

use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Schema;

class HasilRekomendasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Hasil Rekomendasi AI')
                    ->schema([

                        Select::make('id_produk')
                            ->relationship('produk', 'nama_produk')
                            ->disabled(),

                        Select::make('id_pegawai')
                            ->relationship('pegawai', 'nama_pegawai')
                            ->disabled(),

                        TextInput::make('nilai_cf')
                            ->numeric()
                            ->disabled(),

                        TextInput::make('persentase')
                            ->suffix('%')
                            ->disabled(),

                        DateTimePicker::make('tanggal_rekomendasi')
                            ->disabled(),

                    ])
                    ->columns(2),

            ]);
    }
}