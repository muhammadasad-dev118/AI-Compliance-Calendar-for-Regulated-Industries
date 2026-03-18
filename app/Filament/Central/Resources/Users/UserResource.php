<?php

namespace App\Filament\Central\Resources\Users;

use App\Filament\Central\Resources\Users\Pages\CreateUser;
use App\Filament\Central\Resources\Users\Pages\EditUser;
use App\Filament\Central\Resources\Users\Pages\ListUsers;
use App\Filament\Central\Resources\Users\Schemas\UserForm;
use App\Filament\Central\Resources\Users\Tables\UsersTable;
use App\Models\System\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'email';

    public static function form(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(\Filament\Tables\Table $table): \Filament\Tables\Table
    {
        return UsersTable::configure($table);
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
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
