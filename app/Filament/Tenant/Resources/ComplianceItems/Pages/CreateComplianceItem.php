<?php

namespace App\Filament\Tenant\Resources\ComplianceItems\Pages;

use App\Filament\Tenant\Resources\ComplianceItems\ComplianceItemResource;
use Filament\Resources\Pages\CreateRecord;

class CreateComplianceItem extends CreateRecord
{
    protected static string $resource = ComplianceItemResource::class;
}
