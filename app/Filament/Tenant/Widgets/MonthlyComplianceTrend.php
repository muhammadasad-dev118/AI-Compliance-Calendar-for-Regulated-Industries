<?php

namespace App\Filament\Tenant\Widgets;

use App\Models\Document;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class MonthlyComplianceTrend extends ChartWidget
{
    protected ?string $heading = 'Monthly Compliance Trend';

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 1;

    protected ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $months    = [];
        $expiring  = [];
        $renewed   = [];
        $overdue   = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[]   = $date->format('M');
            $start      = $date->copy()->startOfMonth();
            $end        = $date->copy()->endOfMonth();

            $expiring[] = Document::whereBetween('expiry_date', [$start, $end])->count();
            $renewed[]  = Document::where('status', 'active')
                            ->whereBetween('updated_at', [$start, $end])
                            ->count();
            $overdue[]  = Document::where('expiry_date', '<', $start)
                            ->where('status', '!=', 'expired')
                            ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Expiring',
                    'data'  => $expiring,
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245,158,11,0.1)',
                    'fill'  => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Renewed',
                    'data'  => $renewed,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16,185,129,0.1)',
                    'fill'  => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Overdue',
                    'data'  => $overdue,
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239,68,68,0.1)',
                    'fill'  => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'line';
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
