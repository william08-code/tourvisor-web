<?php

namespace App\Filament\Widgets;

use App\Models\RedirectLog;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TopOtaStats extends StatsOverviewWidget
{
    protected ?string $heading = 'OTA Performance';

    protected function getStats(): array
    {
        $otas = ['agoda', 'booking', 'traveloka', 'trip'];

        return collect($otas)->map(function ($ota) {
            return Stat::make(ucfirst($ota), RedirectLog::where('nama_ota', $ota)->count())
                ->description('All time')
                ->color('primary');
        })->toArray();
    }
}
