<?php

namespace App\Filament\Resources\MasterImunisasiResource\Pages;

use App\Filament\Resources\MasterImunisasiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMasterImunisasis extends ListRecords
{
    protected static string $resource = MasterImunisasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
