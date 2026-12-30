<?php

namespace App\Filament\Resources\MasterVitaminResource\Pages;

use App\Filament\Resources\MasterVitaminResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMasterVitamins extends ListRecords
{
    protected static string $resource = MasterVitaminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
