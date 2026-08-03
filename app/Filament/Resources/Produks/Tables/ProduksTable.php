<?php

namespace App\Filament\Resources\Produks\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProduksTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->defaultSort('id_produk', 'desc')

            ->columns([

                ImageColumn::make('gambar')
                    ->label('Foto')
                    ->disk('public')
                    ->circular()
                    ->height(60)
                    ->defaultImageUrl(asset('images/no-image.png')),

                TextColumn::make('nama_produk')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('kategori.nama_kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('harga_jual')
                    ->label('Harga')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('stokProduk.jumlah_stok')
                    ->label('Stok')
                    ->badge()
                    ->sortable()
                    ->color(function ($state) {

                        if ($state <= 0) {
                            return 'danger';
                        }

                        if ($state <= 10) {
                            return 'warning';
                        }

                        return 'success';
                    }),

                TextColumn::make('status')
                    ->label('Status')

                    ->state(function ($record) {

                        $stok = $record->stokProduk?->jumlah_stok ?? 0;

                        if ($stok <= 0) {
                            return 'Habis';
                        }

                        if ($stok <= 10) {
                            return 'Menipis';
                        }

                        return 'Aman';
                    })

                    ->badge()

                    ->color(function ($state) {

                        return match ($state) {

                            'Aman' => 'success',

                            'Menipis' => 'warning',

                            default => 'danger',

                        };
                    }),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(),

            ])

            ->filters([

            ])

            ->recordActions([

                EditAction::make(),

                DeleteAction::make()

                    ->before(function ($record) {

                        if ($record->detailTransaksi()->count() > 0) {

                            Notification::make()

                                ->title('Produk tidak dapat dihapus')

                                ->body('Produk sudah pernah digunakan dalam transaksi.')

                                ->danger()

                                ->send();

                            abort(0);
                        }
                    }),

            ]);
    }
}