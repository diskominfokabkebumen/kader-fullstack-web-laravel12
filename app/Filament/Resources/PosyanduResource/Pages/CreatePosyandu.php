<?php

namespace App\Filament\Resources\PosyanduResource\Pages;

use App\Filament\Resources\PosyanduResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreatePosyandu extends CreateRecord
{
    protected static string $resource = PosyanduResource::class;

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

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();
        if ($user && $user->role !== 'super_admin' && $user->puskesmas_id) {
            $data['puskesmas_id'] = $user->puskesmas_id;
        }

        return $data;
    }
}