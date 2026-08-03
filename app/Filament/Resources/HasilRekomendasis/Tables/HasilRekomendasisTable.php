<?php

namespace App\Filament\Resources\HasilRekomendasis\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables;
use Filament\Tables\Table;

class HasilRekomendasisTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->defaultSort('tanggal_rekomendasi', 'desc')

            ->columns([

                Tables\Columns\TextColumn::make('id_hasil')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('produk.nama_produk')
                    ->label('Produk')
                    ->searchable(),

                Tables\Columns\TextColumn::make('pegawai.nama_pegawai')
                    ->label('Pegawai')
                    ->searchable(),

                Tables\Columns\TextColumn::make('nilai_cf')
                    ->label('Nilai CF')
                    ->numeric(decimalPlaces: 2),

                Tables\Columns\TextColumn::make('persentase')
                    ->label('Persentase')
                    ->formatStateUsing(fn ($state) => $state . '%'),

                Tables\Columns\TextColumn::make('tanggal_rekomendasi')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

            ])

            ->filters([

            ])

            ->recordActions([
            ])

            ->toolbarActions([
              
               
            ]);
    }
}