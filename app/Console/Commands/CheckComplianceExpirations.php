<?php

namespace App\Console\Commands;

use App\Models\Document;
use App\Models\Alert;
use App\Notifications\ComplianceExpiryNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckComplianceExpirations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'compliance:check-expirations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scan documents for upcoming expirations (30, 7, 1 days) and send alerts.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $intervals = [30, 7, 1];

        foreach ($intervals as $days) {
            $targetDate = Carbon::now()->addDays($days)->format('Y-m-d');
            
            $documents = Document::where('expiry_date', $targetDate)
                ->where('status', 'active')
                ->get();

            $this->info("Found {$documents->count()} documents expiring in {$days} days.");

            foreach ($documents as $document) {
                // Send Notification to Owner/Tenant Admin
                // Assuming User models at system level or tenant level need notification
                $users = $document->tenant->users; 

                foreach ($users as $user) {
                    $user->notify(new ComplianceExpiryNotification($document, $days));
                }

                // Create audit record in alerts table
                Alert::updateOrCreate(
                    [
                        'tenant_id' => $document->tenant_id,
                        'compliance_item_id' => $document->compliance_item_id ?? 1, // Fallback if missing
                        'alertable_id' => $document->documentable_id,
                        'alertable_type' => $document->documentable_type,
                        'due_date' => $document->expiry_date,
                    ],
                    [
                        'status' => $days <= 1 ? 'critical' : 'pending',
                    ]
                );
            }
        }

        $this->info('Compliance expiration check completed.');
    }
}
