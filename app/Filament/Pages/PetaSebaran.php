<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class PetaSebaran extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-map';
    protected static ?string $title = 'Peta Sebaran Posyandu';
    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.pages.peta-sebaran';

    public static function canAccess(): bool
    {
        return true;
    }

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Widgets\PosyanduMapWidget::class,
        ];
    }
}
