<?php

namespace App\Filament\Resources\Gejalas\Pages;

use App\Filament\Resources\Gejalas\GejalaResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateGejala extends CreateRecord
{
    protected static string $resource = GejalaResource::class;

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Berhasil')
            ->body('Gejala berhasil ditambahkan.');
    }
}