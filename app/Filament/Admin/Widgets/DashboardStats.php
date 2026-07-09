<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Akomodasi;
use App\Models\Ulasan;
use App\Models\User;
use App\Models\Destinasi;

class DashboardStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Hotel', Akomodasi::where('jenis', 'hotel')->count()),

            Stat::make('Villa', Akomodasi::where('jenis', 'villa')->count()),

            Stat::make('Review', Ulasan::count()),

            Stat::make('User', User::where('role', 'user')->count()),

            Stat::make('Destination', Destinasi::count()),

        ];
    }
}
