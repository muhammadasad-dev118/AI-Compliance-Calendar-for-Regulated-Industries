<?php

namespace App\Filament\Tenant\Widgets;

use App\Models\Alert;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class UrgentComplianceWidget extends BaseWidget
{
    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Alert::where('status', '!=', 'completed')
                    ->where('due_date', '<', now())
                    ->orderBy('due_date', 'asc')
                    ->limit(5)
            )
            ->heading('⚠️ Overdue Compliance Alerts')
            ->description('These items are past their due date and require immediate attention.')
            ->columns([
                Tables\Columns\TextColumn::make('complianceItem.name')
                    ->label('Requirement')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('due_date')
                    ->date()
                    ->color('danger'),
                Tables\Columns\TextColumn::make('due_date')
                    ->label('Overdue By')
                    ->formatStateUsing(fn ($state): string => $state->diffForHumans())
                    ->color('danger'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'critical' => 'danger',
                        'pending' => 'warning',
                        default => 'gray',
                    }),
            ]);
    }
}
