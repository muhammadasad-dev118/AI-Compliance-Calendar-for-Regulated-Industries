<?php

namespace App\Filament\Tenant\Resources\ComplianceItems;

use App\Filament\Tenant\Resources\ComplianceItems\Pages\CreateComplianceItem;
use App\Filament\Tenant\Resources\ComplianceItems\Pages\EditComplianceItem;
use App\Filament\Tenant\Resources\ComplianceItems\Pages\ListComplianceItems;
use App\Filament\Tenant\Resources\ComplianceItems\Schemas\ComplianceItemForm;
use App\Filament\Tenant\Resources\ComplianceItems\Tables\ComplianceItemsTable;
use App\Models\ComplianceItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ComplianceItemResource extends Resource
{
    protected static ?string $model = ComplianceItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return ComplianceItemForm::configure($schema);
    }

    public static function table(\Filament\Tables\Table $table): \Filament\Tables\Table
    {
        return ComplianceItemsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListComplianceItems::route('/'),
            'create' => CreateComplianceItem::route('/create'),
            'edit' => EditComplianceItem::route('/{record}/edit'),
        ];
    }
}
