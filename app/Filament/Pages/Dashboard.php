<?php

namespace App\Filament\Pages;

class Dashboard extends \Filament\Pages\Dashboard
{
    public function getColumns(): int | string | array
    {
        return 3;
    }

    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\WelcomeWidget::class,
            \App\Filament\Widgets\StatsOverview::class,
            \App\Filament\Widgets\PemeriksaanChart::class,
            \App\Filament\Widgets\PenyakitChart::class,
            \App\Filament\Widgets\ImunisasiChart::class,
        ];
    }
}
