<?php

namespace App\Filament\Resources\Rules\Schemas;

use App\Models\Gejala;
use App\Models\Produk;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Rule AI')
                    ->schema([

                        Select::make('id_gejala')
                            ->label('Gejala')
                            ->options(
                                Gejala::orderBy('kode_gejala')
                                    ->pluck('nama_gejala', 'id_gejala')
                            )
                            ->searchable()
                            ->required(),

                        Select::make('id_produk')
                            ->label('Produk')
                            ->options(
                                Produk::orderBy('nama_produk')
                                    ->pluck('nama_produk', 'id_produk')
                            )
                            ->searchable()
                            ->required(),

                        TextInput::make('cf_pakar')
                            ->label('Certainty Factor Pakar')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(1)
                            ->required(),

                    ])
                    ->columns(2),

            ]);
    }
}