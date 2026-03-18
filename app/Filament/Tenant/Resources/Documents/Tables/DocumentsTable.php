<?php

namespace App\Filament\Tenant\Resources\Documents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Storage;

class DocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Columns\TextColumn::make('ai_processing_status')
                    ->label('AI Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'processing' => 'warning',
                        'failed' => 'danger',
                        default => 'gray',
                    }),
                Columns\TextColumn::make('complianceItem.name')
                    ->sortable(),
                Columns\TextColumn::make('category')
                    ->badge()
                    ->sortable(),
                Columns\TextColumn::make('tags')
                    ->badge()
                    ->separator(','),
                Columns\TextColumn::make('documentable_type')
                    ->label('Type')
                    ->formatStateUsing(fn (string $state): string => str_contains($state, 'Truck') ? 'Truck' : 'Driver'),
                Columns\TextColumn::make('expiry_date')
                    ->date()
                    ->sortable()
                    ->color(fn ($state): string => $state < now() ? 'danger' : 'gray'),
                Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'valid' => 'success',
                        'expired' => 'danger',
                        'pending' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'valid' => 'Valid',
                        'expired' => 'Expired',
                        'pending' => 'Pending',
                    ]),
                \Filament\Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'insurance' => 'Insurance',
                        'permit' => 'Permit',
                        'registration' => 'Registration',
                        'driver_license' => 'Driver License',
                        'other' => 'Other',
                    ]),
            ])
            ->recordActions([
                Action::make('download')
                    ->label('Download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(fn ($record) => Storage::disk('local')->download($record->file_path))
                    ->visible(fn ($record) => !empty($record->file_path)),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
