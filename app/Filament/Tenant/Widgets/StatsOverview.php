<?php

namespace App\Filament\Tenant\Widgets;

use App\Models\Alert;
use App\Models\Document;
use App\Models\Tenant\Driver;
use App\Models\Truck;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 0;

    protected function getStats(): array
    {
        $totalTrucks  = Truck::count();
        $activeDrivers = Driver::where('status', 'active')->count();
        $totalDocs    = Document::count();
        $overdueDocs  = Document::where('expiry_date', '<', now())->count();
        $upcomingDocs = Document::whereBetween('expiry_date', [now(), now()->addDays(30)])->count();
        $alertsSent   = Alert::count();
        $pendingAlerts = Alert::where('status', 'pending')->count();

        return [
            Stat::make('Total Trucks', $totalTrucks)
                ->description('Fleet size')
                ->descriptionIcon('heroicon-m-truck')
                ->chart($this->getWeeklyTrend(Truck::class))
                ->color('success'),

            Stat::make('Active Drivers', $activeDrivers)
                ->description('Ready for assignment')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),

            Stat::make('Total Documents', $totalDocs)
                ->description("{$overdueDocs} overdue")
                ->descriptionIcon('heroicon-m-document-text')
                ->color($overdueDocs > 0 ? 'danger' : 'success'),

            Stat::make('Upcoming Renewals', $upcomingDocs)
                ->description('Next 30 days')
                ->descriptionIcon('heroicon-m-calendar')
                ->chart($this->getUpcomingTrend())
                ->color('warning'),

            Stat::make('Overdue Items', $overdueDocs)
                ->description('Need immediate attention')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),

            Stat::make('Alerts Sent', $alertsSent)
                ->description("{$pendingAlerts} pending")
                ->descriptionIcon('heroicon-m-bell-alert')
                ->color('gray'),
        ];
    }

    protected function getWeeklyTrend(string $model): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $data[] = $model::whereDate('created_at', '<=', now()->subDays($i))->count();
        }
        return $data;
    }

    protected function getUpcomingTrend(): array
    {
        $data = [];
        for ($i = 0; $i < 7; $i++) {
            $day = now()->addDays($i);
            $data[] = Document::whereDate('expiry_date', $day)->count();
        }
        return $data;
    }
}
