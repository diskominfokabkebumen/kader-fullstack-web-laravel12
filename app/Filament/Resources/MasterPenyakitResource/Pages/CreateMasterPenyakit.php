<?php

namespace App\Filament\Resources\MasterPenyakitResource\Pages;

use App\Filament\Resources\MasterPenyakitResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMasterPenyakit extends CreateRecord
{
    protected static string $resource = MasterPenyakitResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }


    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('back')
                ->label('Kembali')
                ->color('gray')
                ->icon('heroicon-m-arrow-left')
                ->url($this->getResource()::getUrl('index')),
        ];
    }

}