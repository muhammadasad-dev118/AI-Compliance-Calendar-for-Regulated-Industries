<?php

namespace App\Filament\Tenant\Resources\ComplianceItems\Schemas;

use Filament\Schemas\Schema;

class ComplianceItemForm
{
    public static function configure(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                \Filament\Forms\Components\Select::make('type')
                    ->options([
                        'truck' => 'Truck Compliance',
                        'driver' => 'Driver Compliance',
                        'company' => 'Company Compliance',
                    ])
                    ->required(),
                \Filament\Forms\Components\Select::make('category')
                    ->options([
                        'dot_inspection' => 'DOT Inspection',
                        'insurance_renewal' => 'Insurance Renewal',
                        'truck_registration' => 'Truck Registration Renewal',
                        'driver_license' => 'Driver License Expiration',
                        'permits' => 'Permits',
                        'other' => 'Other',
                    ])
                    ->required(),
                \Filament\Forms\Components\Select::make('frequency')
                    ->options([
                        'once' => 'One Time',
                        'monthly' => 'Monthly',
                        'quarterly' => 'Quarterly',
                        'annually' => 'Annually',
                        'biennially' => 'Every 2 Years',
                    ])
                    ->required(),
                \Filament\Forms\Components\TextInput::make('required_document_type')
                    ->placeholder('e.g. Physical Exam, Registration Copy')
                    ->maxLength(255),
                \Filament\Forms\Components\Textarea::make('description')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
