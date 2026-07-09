<?php

namespace App\Filament\Widgets;

use App\Models\RedirectLog;
use App\Models\Akomodasi;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TopAccommodationStats extends StatsOverviewWidget
{
    protected ?string $heading = 'Top Accommodation';

    protected function getStats(): array
    {
        $top = RedirectLog::selectRaw('id_akomodasi, COUNT(*) as total')
            ->whereNotNull('id_akomodasi')
            ->groupBy('id_akomodasi')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return $top->map(function ($item) {
            $akomodasi = Akomodasi::find($item->id_akomodasi);

            return Stat::make(
                $akomodasi?->nama_akomodasi ?? 'Unknown',
                $item->total
            )
            ->description('Total clicks')
            ->color('primary');
        })->toArray();
    }
}
