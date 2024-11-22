<?php

namespace App\Filament\Resources\JobResource\Widgets;

use App\Models\JobPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make("Active Job Positions", JobPosition::where("active", "1")->count()),
        ];
    }
}
