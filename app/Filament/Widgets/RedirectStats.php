<?php

namespace App\Filament\Widgets;

use App\Models\RedirectLog;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RedirectStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $total = RedirectLog::count();
        $today = RedirectLog::whereDate('created_at', today())->count();

        $guest = RedirectLog::whereNull('id_user')->count();
        $user  = RedirectLog::whereNotNull('id_user')->count();

        return [
            Stat::make('Total Clicks', $total)
                ->description('All time')
                ->color('primary'),

            Stat::make('Clicks Today', $today)
                ->description(now()->format('d M Y'))
                ->color('success'),

            Stat::make('Guest Clicks', $guest)
                ->description('Unauthenticated')
                ->color('warning'),

            Stat::make('User Clicks', $user)
                ->description('Logged in users')
                ->color('info'),
        ];
    }
}
