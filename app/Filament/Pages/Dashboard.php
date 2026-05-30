<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Panou Principal';
    
    public static function getNavigationLabel(): string
    {
        return 'Panou Principal';
    }
}
