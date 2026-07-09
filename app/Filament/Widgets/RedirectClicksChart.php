<?php

namespace App\Filament\Widgets;

use App\Models\RedirectLog;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class RedirectClicksChart extends ChartWidget
{
    protected static ?string $heading = 'Redirect Clicks (Last 14 Days)';

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $data = RedirectLog::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->where('created_at', '>=', now()->subDays(14))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Clicks',
                    'data' => $data->pluck('total')->map(fn ($v) => (int) $v),
                    'borderWidth' => 2,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $data->pluck('date')->map(
                fn ($date) => Carbon::parse($date)->format('d M')
            ),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                        'stepSize' => 1,
                    ],
                ],
            ],
        ];
    }
}
