<?php

namespace App\Filament\Resources\MasterImunisasiResource\Pages;

use App\Filament\Resources\MasterImunisasiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMasterImunisasi extends EditRecord
{
    protected static string $resource = MasterImunisasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('back')
                ->label('Kembali')
                ->color('gray')
                ->icon('heroicon-m-arrow-left')
                ->url($this->getResource()::getUrl('index')),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

}