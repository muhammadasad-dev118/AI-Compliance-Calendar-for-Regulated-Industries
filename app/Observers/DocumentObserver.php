<?php

namespace App\Observers;

use App\Models\Document;

class DocumentObserver
{
    public function saving(Document $document): void
    {
        if ($document->expiry_date && \Illuminate\Support\Carbon::parse($document->expiry_date)->isPast()) {
            $document->status = 'expired';
        }
    }

    /**
     * Handle the Document "created" event.
     */
    public function created(Document $document): void
    {
        //
    }

    /**
     * Handle the Document "updated" event.
     */
    public function updated(Document $document): void
    {
        //
    }

    /**
     * Handle the Document "deleted" event.
     */
    public function deleted(Document $document): void
    {
        //
    }

    /**
     * Handle the Document "restored" event.
     */
    public function restored(Document $document): void
    {
        //
    }

    /**
     * Handle the Document "force deleted" event.
     */
    public function forceDeleted(Document $document): void
    {
        //
    }
}
