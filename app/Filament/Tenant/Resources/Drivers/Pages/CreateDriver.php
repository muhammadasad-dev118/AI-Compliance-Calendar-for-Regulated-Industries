<?php

namespace App\Filament\Tenant\Resources\Drivers\Pages;

use App\Filament\Tenant\Resources\Drivers\DriverResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDriver extends CreateRecord
{
    protected static string $resource = DriverResource::class;
}
