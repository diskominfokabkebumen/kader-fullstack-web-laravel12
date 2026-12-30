<?php

namespace App\Filament\Resources\MasterVitaminResource\Pages;

use App\Filament\Resources\MasterVitaminResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMasterVitamin extends EditRecord
{
    protected static string $resource = MasterVitaminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
