<?php

namespace App\Filament\Tenant\Resources\Drivers;

use App\Filament\Tenant\Resources\Drivers\Pages\CreateDriver;
use App\Filament\Tenant\Resources\Drivers\Pages\EditDriver;
use App\Filament\Tenant\Resources\Drivers\Pages\ListDrivers;
use App\Filament\Tenant\Resources\Drivers\Schemas\DriverForm;
use App\Filament\Tenant\Resources\Drivers\Tables\DriversTable;
use App\Models\Tenant\Driver;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DriverResource extends Resource
{
    protected static ?string $model = Driver::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'first_name';

    public static function form(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return DriverForm::configure($schema);
    }

    public static function table(\Filament\Tables\Table $table): \Filament\Tables\Table
    {
        return DriversTable::configure($table);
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
            'index' => ListDrivers::route('/'),
            'create' => CreateDriver::route('/create'),
            'edit' => EditDriver::route('/{record}/edit'),
        ];
    }
}
