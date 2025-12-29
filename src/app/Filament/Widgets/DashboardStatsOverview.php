<?php

namespace App\Filament\Widgets;

use App\Models\LayananLintasSektor;
use App\Models\Komunitas;
use App\Models\Hotline;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStatsOverview extends BaseWidget
{
    // protected function getHeading(): ?string
    // {
    //     return 'Ringkasan Data Utama';
    // }

    protected function getStats(): array
    {
        return [
            Stat::make('Layanan Lintas Sektor', LayananLintasSektor::count())
                ->icon('heroicon-o-link')
                ->description('Total Layanan Lintas Sektor')
                ->color('info'),

            Stat::make('Komunitas', Komunitas::count())
                ->icon('heroicon-o-users')
                ->description('Total Komunitas')
                ->color('success'),

            Stat::make('Hotline', Hotline::count())
                ->icon('heroicon-o-phone')
                ->description('Total Hotline')
                ->color('danger'),
        ];
    }
}
