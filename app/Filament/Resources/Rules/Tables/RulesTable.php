<?php

namespace App\Filament\Resources\Rules\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id_rule')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('gejala.kode_gejala')
                    ->label('Kode')
                    ->searchable(),

                TextColumn::make('gejala.nama_gejala')
                    ->label('Nama Gejala')
                    ->searchable(),

                TextColumn::make('produk.nama_produk')
                    ->label('Produk')
                    ->searchable(),

                TextColumn::make('cf_pakar')
                    ->label('CF Pakar')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i'),

            ])

            ->filters([
                //
            ])

            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}