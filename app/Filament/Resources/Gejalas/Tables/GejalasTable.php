<?php

namespace App\Filament\Resources\Gejalas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GejalasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id_gejala')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('kode_gejala')
                    ->label('Kode')
                    ->badge()
                    ->sortable()
                    ->searchable(),

                TextColumn::make('nama_gejala')
                    ->label('Nama Gejala')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('pertanyaan')
                    ->label('Pertanyaan')
                    ->limit(60)
                    ->wrap(),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

            ])
            ->defaultSort('id_gejala')
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}