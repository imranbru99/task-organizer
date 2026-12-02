<?php

namespace App\Filament\DeskWidgets;

use App\Models\BinnedTask;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Bins', (string) BinnedTask::query()->count())
                ->description('Binboard records')
                ->color('primary'),
        ];
    }
}
