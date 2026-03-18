<?php

namespace App\Filament\Tenant\Resources\Documents\Pages;

use App\Filament\Tenant\Resources\Documents\DocumentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDocument extends CreateRecord
{
    protected static string $resource = DocumentResource::class;
}
