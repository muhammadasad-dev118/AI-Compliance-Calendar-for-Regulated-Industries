<?php

namespace App\Filament\Tenant\Widgets;

use App\Models\Document;
use App\Models\Alert;
use Filament\Widgets\ChartWidget;

class ComplianceStatusChart extends ChartWidget
{
    protected ?string $heading = 'Compliance Health';

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 1;

    protected ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $valid    = Document::where('expiry_date', '>=', now()->addDays(30))->count();
        $expiring = Document::whereBetween('expiry_date', [now(), now()->addDays(30)])->count();
        $expired  = Document::where('expiry_date', '<', now())->count();
        $pending  = Document::where('status', 'pending')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Documents',
                    'data'  => [$valid, $expiring, $expired, $pending],
                    'backgroundColor' => [
                        '#10b981', // green – valid
                        '#f59e0b', // amber – expiring
                        '#ef4444', // red – expired
                        '#6b7280', // gray – pending
                    ],
                    'borderWidth' => 0,
                ],
            ],
            'labels' => ['Valid', 'Expiring Soon', 'Expired', 'Pending Review'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}
