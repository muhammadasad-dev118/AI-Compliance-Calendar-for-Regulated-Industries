<?php

namespace App\Observers;

use App\Models\Alert;

class AlertObserver
{
    public function saving(Alert $alert): void
    {
        if ($alert->due_date && \Illuminate\Support\Carbon::parse($alert->due_date)->isPast()) {
            $alert->status = 'overdue';
        }
    }

    /**
     * Handle the Alert "created" event.
     */
    public function created(Alert $alert): void
    {
        //
    }

    /**
     * Handle the Alert "updated" event.
     */
    public function updated(Alert $alert): void
    {
        //
    }

    /**
     * Handle the Alert "deleted" event.
     */
    public function deleted(Alert $alert): void
    {
        //
    }

    /**
     * Handle the Alert "restored" event.
     */
    public function restored(Alert $alert): void
    {
        //
    }

    /**
     * Handle the Alert "force deleted" event.
     */
    public function forceDeleted(Alert $alert): void
    {
        //
    }
}
