<?php

namespace App\Filament\Widgets;

use App\Models\Licitatie;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use NumberFormatter;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $fmt = new NumberFormatter('ro_RO', NumberFormatter::CURRENCY);
        
        $totalValoare = Licitatie::sum('valoare_estimata');
        $totalAcceptata = Licitatie::where('status', 'acceptata')->sum('valoare_acceptata');
        $numarLicitatii = Licitatie::count();
        $rataSucces = $numarLicitatii > 0 
            ? (Licitatie::where('status', 'acceptata')->count() / $numarLicitatii) * 100 
            : 0;

        return [
            Stat::make('Total Valoare Estimată', $fmt->formatCurrency($totalValoare, 'RON'))
                ->description('Valoarea totală a tuturor licitațiilor găsite')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('info'),
            Stat::make('Total Valoare Acceptată', $fmt->formatCurrency($totalAcceptata, 'RON'))
                ->description('Suma licitațiilor cu statusul "Acceptată"')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Număr Total Licitații', $numarLicitatii)
                ->description('Totalul licitațiilor înregistrate în sistem')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('gray'),
            Stat::make('Rata de Succes', number_format($rataSucces, 1) . '%')
                ->description('Procentul licitațiilor acceptate din total')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color($rataSucces > 50 ? 'success' : ($rataSucces > 20 ? 'warning' : 'danger')),
        ];
    }
}
