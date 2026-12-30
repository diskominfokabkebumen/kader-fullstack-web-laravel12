<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class RoleInfoWidget extends Widget
{
    protected static string $view = 'filament.widgets.role-info-widget';
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 1;
}
