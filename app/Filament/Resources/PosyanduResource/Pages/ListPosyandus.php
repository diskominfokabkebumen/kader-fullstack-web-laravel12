<?php

namespace App\Filament\Resources\PosyanduResource\Pages;

use App\Filament\Resources\PosyanduResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPosyandus extends ListRecords
{
    protected static string $resource = PosyanduResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->mutateFormDataUsing(function (array $data): array {
                    $user = auth()->user();
                    if ($user?->role === 'admin_puskesmas' && $user?->puskesmas_id) {
                        $data['puskesmas_id'] = $user->puskesmas_id;
                    }
                    return $data;
                }),
        ];
    }
}
