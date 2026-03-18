<?php

namespace App\Filament\Tenant\Resources\Alerts\Schemas;

use Filament\Schemas\Schema;

class AlertForm
{
    public static function configure(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\Select::make('compliance_item_id')
                    ->relationship('complianceItem', 'name')
                    ->required(),
                \Filament\Forms\Components\MorphToSelect::make('alertable')
                    ->types([
                        \Filament\Forms\Components\MorphToSelect\Type::make(\App\Models\Truck::class)
                            ->titleAttribute('unit_number'),
                        \Filament\Forms\Components\MorphToSelect\Type::make(\App\Models\Tenant\Driver::class)
                            ->titleAttribute('first_name'),
                    ])
                    ->required(),
                \Filament\Forms\Components\DatePicker::make('due_date')
                    ->required(),
                \Filament\Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'overdue' => 'Overdue',
                    ])
                    ->required()
                    ->default('pending'),
            ]);
    }
}
