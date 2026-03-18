<?php

namespace App\Filament\Tenant\Resources\Trucks;

use App\Filament\Tenant\Resources\Trucks\Pages\CreateTruck;
use App\Filament\Tenant\Resources\Trucks\Pages\EditTruck;
use App\Filament\Tenant\Resources\Trucks\Pages\ListTrucks;
use App\Filament\Tenant\Resources\Trucks\Schemas\TruckForm;
use App\Filament\Tenant\Resources\Trucks\Tables\TrucksTable;
use App\Models\Truck;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TruckResource extends Resource
{
    protected static ?string $model = Truck::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'unit_number';

    public static function form(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return TruckForm::configure($schema);
    }

    public static function table(\Filament\Tables\Table $table): \Filament\Tables\Table
    {
        return TrucksTable::configure($table);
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
            'index' => ListTrucks::route('/'),
            'create' => CreateTruck::route('/create'),
            'edit' => EditTruck::route('/{record}/edit'),
        ];
    }
}
