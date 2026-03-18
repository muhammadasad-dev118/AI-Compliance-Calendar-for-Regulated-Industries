<?php

namespace App\Filament\Tenant\Widgets;

use App\Models\Alert;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class AlertsAnalyticsChart extends ChartWidget
{
    protected ?string $heading = 'Alerts Activity (Last 7 Days)';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '250px';

    protected function getData(): array
    {
        $labels = [];
        $sent   = [];
        $resolved = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[]   = $date->format('D');
            $sent[]     = Alert::whereDate('created_at', $date)->count();
            $resolved[] = Alert::whereDate('updated_at', $date)
                            ->where('status', 'completed')
                            ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Alerts Created',
                    'data'  => $sent,
                    'backgroundColor' => 'rgba(245,158,11,0.8)',
                    'borderRadius' => 6,
                ],
                [
                    'label' => 'Alerts Resolved',
                    'data'  => $resolved,
                    'backgroundColor' => 'rgba(16,185,129,0.8)',
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                ],
            ],
        ];
    }
}
