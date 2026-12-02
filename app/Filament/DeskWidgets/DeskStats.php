<?php

namespace App\Filament\DeskWidgets;

use App\Models\PurchaseOrder;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('POs', (string) PurchaseOrder::query()->count())
                ->description('Podesk records')
                ->color('primary'),
        ];
    }
}
