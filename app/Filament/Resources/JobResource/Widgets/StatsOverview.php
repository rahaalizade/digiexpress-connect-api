<?php

namespace App\Filament\Resources\JobResource\Widgets;

use App\Models\JobsPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make("Active Job Positions", JobsPosition::where("active", "1")->count()),
        ];
    }
}
