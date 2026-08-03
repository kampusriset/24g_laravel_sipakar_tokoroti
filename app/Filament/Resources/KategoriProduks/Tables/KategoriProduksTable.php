<?php

namespace App\Filament\Resources\KategoriProduks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KategoriProduksTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->defaultSort('id_kategori', 'desc')

            ->columns([

                TextColumn::make('id_kategori')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('nama_kategori')
                    ->label('Nama Kategori')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('produk_count')
                    ->label('Jumlah Produk')
                    ->counts('produk')
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'success' : 'gray'),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Diupdate')
                    ->since()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])

            ->filters([

            ])

            ->recordActions([

                EditAction::make(),

                DeleteAction::make()

                    ->before(function ($record) {

                        if ($record->produk()->count() > 0) {

                            Notification::make()
                                ->title('Kategori tidak dapat dihapus')
                                ->body('Kategori masih digunakan oleh produk.')
                                ->danger()
                                ->send();

                            abort(0);
                        }
                    }),

            ])

            ->toolbarActions([

                BulkActionGroup::make([

                    DeleteBulkAction::make(),

                ]),

            ]);
    }
}