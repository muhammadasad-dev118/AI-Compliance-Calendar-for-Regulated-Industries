<?php

namespace App\Filament\Tenant\Resources\Alerts\Pages;

use App\Filament\Tenant\Resources\Alerts\AlertResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAlert extends EditRecord
{
    protected static string $resource = AlertResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
