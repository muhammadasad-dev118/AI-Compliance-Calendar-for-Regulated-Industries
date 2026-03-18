<?php

namespace App\Filament\Tenant\Resources\Documents\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components;

class DocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\Section::make('AI Analysis')
                    ->description('Automatically extracted data from the document.')
                    ->schema([
                        \Filament\Forms\Components\Placeholder::make('ai_status')
                            ->label('Processing Status')
                            ->content(fn ($record) => $record?->ai_processing_status ?? 'pending'),
                        Components\Actions::make([
                            \Filament\Actions\Action::make('autofill')
                                ->label('Apply AI Suggestions')
                                ->icon('heroicon-m-sparkles')
                                ->visible(fn ($record) => $record?->ai_processing_status === 'completed')
                                ->action(function ($record, $set) {
                                    $metadata = $record->ai_metadata;
                                    if (!$metadata) return;

                                    if (isset($metadata['policy_number'])) {
                                        $set('name', $metadata['policy_number']);
                                    }
                                    if (isset($metadata['expiry_date'])) {
                                        $set('expiry_date', $metadata['expiry_date']);
                                    }
                                    if (isset($metadata['document_type'])) {
                                        $set('category', $metadata['document_type']);
                                    }
                                }),
                        ]),
                    ])
                    ->columns(['md' => 2])
                    ->collapsible(),

                \Filament\Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                \Filament\Forms\Components\Select::make('compliance_item_id')
                    ->relationship('complianceItem', 'name')
                    ->required(),
                \Filament\Forms\Components\Select::make('category')
                    ->options([
                        'insurance' => 'Insurance',
                        'permit' => 'Permit',
                        'registration' => 'Registration',
                        'driver_license' => 'Driver License',
                        'other' => 'Other',
                    ])
                    ->required(),
                \Filament\Forms\Components\TagsInput::make('tags')
                    ->separator(','),
                \Filament\Forms\Components\MorphToSelect::make('documentable')
                    ->types([
                        \Filament\Forms\Components\MorphToSelect\Type::make(\App\Models\Truck::class)
                            ->titleAttribute('unit_number'),
                        \Filament\Forms\Components\MorphToSelect\Type::make(\App\Models\Tenant\Driver::class)
                            ->titleAttribute('first_name'),
                    ])
                    ->required(),
                \Filament\Forms\Components\FileUpload::make('file_path')
                    ->label('Document File')
                    ->required()
                    ->disk('local')
                    ->directory('compliance-documents'),
                \Filament\Forms\Components\DatePicker::make('expiry_date'),
                \Filament\Forms\Components\Select::make('status')
                    ->options([
                        'valid' => 'Valid',
                        'expired' => 'Expired',
                        'pending' => 'Pending Review',
                    ])
                    ->required()
                    ->default('pending'),
            ]);
    }
}
