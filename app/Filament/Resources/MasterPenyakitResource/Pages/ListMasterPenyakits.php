<?php

namespace App\Filament\Resources\MasterPenyakitResource\Pages;

use App\Filament\Resources\MasterPenyakitResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMasterPenyakits extends ListRecords
{
    protected static string $resource = MasterPenyakitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
