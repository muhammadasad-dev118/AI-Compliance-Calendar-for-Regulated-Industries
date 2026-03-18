<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Cashier\Billable;

class Tenant extends Model
{
    use Billable;

    protected $fillable = [
        'name',
        'slug',
        'stripe_id',
        'pm_type',
        'pm_last_four',
        'trial_ends_at',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function trucks(): HasMany
    {
        return $this->hasMany(\App\Models\Truck::class);
    }

    public function drivers(): HasMany
    {
        return $this->hasMany(\App\Models\Tenant\Driver::class);
    }

    public function complianceItems(): HasMany
    {
        return $this->hasMany(\App\Models\ComplianceItem::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(\App\Models\Document::class);
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(\App\Models\Alert::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(\App\Models\ActivityLog::class);
    }
}
