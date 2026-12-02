<?php

namespace App\Filament\DeskWidgets;

use App\Models\BizCashWeek;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Cash', (string) BizCashWeek::query()->count())
                ->description('Bizcash records')
                ->color('primary'),
        ];
    }
}
