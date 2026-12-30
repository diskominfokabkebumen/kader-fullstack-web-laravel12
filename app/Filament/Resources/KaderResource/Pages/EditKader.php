<?php

namespace App\Filament\Resources\KaderResource\Pages;

use App\Filament\Resources\KaderResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditKader extends EditRecord
{
    protected static string $resource = KaderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Kembali')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url($this->getResource()::getUrl('index')),
            Actions\DeleteAction::make()->iconButton()->tooltip("Hapus"),
        ];
    }
}