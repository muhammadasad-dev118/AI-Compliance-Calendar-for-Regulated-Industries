<?php

namespace App\Filament\Tenant\Resources\Trucks\Pages;

use App\Filament\Tenant\Resources\Trucks\TruckResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTruck extends CreateRecord
{
    protected static string $resource = TruckResource::class;
}
