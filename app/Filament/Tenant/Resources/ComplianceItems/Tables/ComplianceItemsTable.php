<?php

namespace App\Filament\Tenant\Resources\ComplianceItems\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class ComplianceItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'truck' => 'info',
                        'driver' => 'warning',
                        'company' => 'success',
                        default => 'gray',
                    }),
                \Filament\Tables\Columns\TextColumn::make('frequency')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('required_document_type')
                    ->searchable(),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'truck' => 'Truck',
                        'driver' => 'Driver',
                        'company' => 'Company',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
