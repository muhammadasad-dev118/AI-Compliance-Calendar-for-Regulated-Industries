<?php

namespace App\Filament\Tenant\Pages;

use App\Models\System\Tenant;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Pages\Tenancy\RegisterTenant;

class CreateTenant extends RegisterTenant
{
    public static function getLabel(): string
    {
        return 'Create Company';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Company Name')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    protected function handleRegistration(array $data): Tenant
    {
        $tenant = Tenant::create($data);

        auth()->user()->update(['tenant_id' => $tenant->id]);

        return $tenant;
    }
}

