<?php

namespace App\Filament\Tenant\Resources\Trucks\Schemas;

use Filament\Schemas\Schema;

class TruckForm
{
    public static function configure(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('unit_number')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignorable: fn ($record) => $record),
                \Filament\Forms\Components\Select::make('driver_id')
                    ->label('Assigned Driver')
                    ->relationship('driver', 'first_name')
                    ->searchable()
                    ->preload()
                    ->placeholder('Select a driver'),
                \Filament\Forms\Components\TextInput::make('vin')
                    ->label('VIN')
                    ->required()
                    ->maxLength(17)
                    ->unique(ignorable: fn ($record) => $record),
                \Filament\Schemas\Components\Grid::make(3)
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('make')
                            ->required()
                            ->maxLength(255),
                        \Filament\Forms\Components\TextInput::make('model')
                            ->required()
                            ->maxLength(255),
                        \Filament\Forms\Components\TextInput::make('year')
                            ->required()
                            ->numeric()
                            ->minValue(1900)
                            ->maxValue(date('Y') + 1),
                    ]),
                \Filament\Forms\Components\TextInput::make('license_plate')
                    ->required()
                    ->maxLength(255),
                \Filament\Forms\Components\Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                        'maintenance' => 'Maintenance',
                    ])
                    ->required()
                    ->default('active'),
            ]);
    }
}
