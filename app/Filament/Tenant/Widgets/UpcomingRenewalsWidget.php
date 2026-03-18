<?php

namespace App\Filament\Tenant\Widgets;

use App\Models\Document;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class UpcomingRenewalsWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Document::where('expiry_date', '>=', now())
                    ->where('expiry_date', '<=', now()->addDays(30))
                    ->orderBy('expiry_date')
                    ->limit(10)
            )
            ->heading('Upcoming Renewals (Next 30 Days)')
            ->description('Documents that need to be renewed soon.')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Document')
                    ->weight('bold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'insurance' => 'info',
                        'permit' => 'success',
                        'registration' => 'warning',
                        'driver_license' => 'primary',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('expiry_date')
                    ->date()
                    ->sortable()
                    ->color(fn ($state): string => $state->diffInDays(now()) <= 7 ? 'danger' : 'warning'),
                Tables\Columns\TextColumn::make('expiry_date')
                    ->label('Days Left')
                    ->formatStateUsing(fn ($state): string => $state->diffInDays(now()) . ' days')
                    ->color(fn ($state): string => $state->diffInDays(now()) <= 7 ? 'danger' : 'warning'),
                Tables\Columns\TextColumn::make('documentable_type')
                    ->label('Linked To')
                    ->formatStateUsing(fn (string $state): string => str_contains($state, 'Truck') ? 'Truck' : 'Driver'),
            ]);
    }
}
