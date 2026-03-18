<?php

namespace App\Notifications;

use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ComplianceExpiryNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Document $document, public int $daysRemaining)
    {
    }

    public function via(object $notifiable): array
    {
        $channels = ['mail', 'database'];
        
        // Add SMS if Vonage keys are configured
        if (config('services.vonage.key')) {
            $channels[] = 'vonage';
        }
        
        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $category = $this->document->category;
        $type = ucfirst(str_replace('_', ' ', $category ?: 'document'));
        
        $documentable = $this->document->documentable;
        $ownerName = $documentable ? $documentable->name : 'your unit';

        return (new MailMessage)
                    ->error()
                    ->subject("Compliance Alert: {$type} Expiring in {$this->daysRemaining} Days")
                    ->line("The following document for {$ownerName} is expiring soon:")
                    ->line("**Document:** {$this->document->name}")
                    ->line("**Category:** {$type}")
                    ->line("**Expiry Date:** " . $this->document->expiry_date->format('M d, Y'))
                    ->action('Renew Document', url('/admin/documents/' . $this->document->id . '/edit'))
                    ->line('Please ensure this is renewed to remain compliant.');
    }

//    public function toVonage(object $notifiable): VonageMessage
//    {
//        return (new VonageMessage)
//                    ->content("Alert: Your {$this->document->name} is expiring in {$this->daysRemaining} days. Please renew.");
//    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'document_id' => $this->document->id,
            'name' => $this->document->name,
            'days_remaining' => $this->daysRemaining,
            'expiry_date' => $this->document->expiry_date->format('Y-m-d'),
        ];
    }
}
