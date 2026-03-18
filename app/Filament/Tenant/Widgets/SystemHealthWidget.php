<?php

namespace App\Filament\Tenant\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SystemHealthWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Database Connection', $this->checkDatabase())
                ->description('MySQL connection status')
                ->descriptionIcon('heroicon-m-circle-stack')
                ->color($this->checkDatabase() === 'Healthy' ? 'success' : 'danger'),

            Stat::make('Cache System', $this->checkCache())
                ->description('Redis/File cache status')
                ->descriptionIcon('heroicon-m-bolt')
                ->color($this->checkCache() === 'Active' ? 'success' : 'danger'),

            Stat::make('Background Workers', $this->checkQueue())
                ->description('Pending jobs count')
                ->descriptionIcon('heroicon-m-cpu-chip')
                ->color('info'),
        ];
    }

    private function checkDatabase(): string
    {
        try {
            \Illuminate\Support\Facades\DB::connection()->getPdo();
            return 'Healthy';
        } catch (\Exception $e) {
            return 'Unreachable';
        }
    }

    private function checkCache(): string
    {
        try {
            \Illuminate\Support\Facades\Cache::put('health_check', true, 10);
            return \Illuminate\Support\Facades\Cache::get('health_check') ? 'Active' : 'Missing';
        } catch (\Exception $e) {
            return 'Offline';
        }
    }

    private function checkQueue(): string
    {
        try {
            $count = \Illuminate\Support\Facades\DB::table('jobs')->count();
            return "{$count} Pending";
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }
}
