<?php

namespace App\Filament\Resources\Gejalas\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class GejalaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Gejala')
                    ->schema([

                        TextInput::make('kode_gejala')
                            ->label('Kode Gejala')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->placeholder('Contoh: G001')
                            ->maxLength(10),

                        TextInput::make('nama_gejala')
                            ->label('Nama Gejala')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Suka makanan manis'),

                        Textarea::make('pertanyaan')
                            ->label('Pertanyaan untuk Pelanggan')
                            ->required()
                            ->rows(3)
                            ->placeholder('Contoh: Apakah Anda menyukai makanan yang manis?'),

                    ])
                    ->columns(2),
            ]);
    }
}