<?php

namespace App\Filament\Tenant\Resources\Drivers\Schemas;

use Filament\Schemas\Schema;

class DriverForm
{
    public static function configure(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Grid::make(2)
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('first_name')
                            ->required()
                            ->maxLength(255),
                        \Filament\Forms\Components\TextInput::make('last_name')
                            ->required()
                            ->maxLength(255),
                    ]),
                \Filament\Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignorable: fn ($record) => $record),
                \Filament\Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->maxLength(255),
                \Filament\Schemas\Components\Grid::make(2)
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('license_number')
                            ->required()
                            ->maxLength(255),
                        \Filament\Forms\Components\DatePicker::make('license_expiry')
                            ->required()
                            ->label('License Expiry Date'),
                    ]),
                \Filament\Forms\Components\Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                        'suspended' => 'Suspended',
                    ])
                    ->required()
                    ->default('active'),
            ]);
    }
}
