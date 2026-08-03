<?php

namespace App\Filament\Resources\BahanBakus\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BahanBakuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                TextInput::make('nama_bahan')
                    ->label('Nama Bahan')
                    ->required()
                    ->maxLength(100)
                    ->columnSpanFull(),

                Select::make('satuan')
                    ->label('Satuan')
                    ->options([
                        'Kg'    => 'Kg',
                        'Gram'  => 'Gram',
                        'Liter' => 'Liter',
                        'Ml'    => 'Ml',
                        'Pcs'   => 'Pcs',
                    ])
                    ->required(),

                TextInput::make('stok')
                    ->label('Stok')
                    ->numeric()
                    ->default(0)
                    ->required(),

            ]);
    }
}