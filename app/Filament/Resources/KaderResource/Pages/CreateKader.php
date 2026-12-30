<?php

namespace App\Filament\Resources\KaderResource\Pages;

use App\Filament\Resources\KaderResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreateKader extends CreateRecord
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
        ];
    }
}