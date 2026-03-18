<?php

namespace App\Services;

use App\Models\System\Tenant;
use Illuminate\Support\Facades\Log;

class SubscriptionService
{
    /**
     * Get the current plan key for a tenant.
     */
    public function getCurrentPlan(Tenant $tenant): string
    {
        $subscription = $tenant->subscriptions()->active()->first();

        if (!$subscription) {
            return 'starter';
        }

        $priceId = $subscription->items->first()?->stripe_price;

        foreach (config('saas.plans') as $key => $plan) {
            if ($priceId === $plan['price_id_monthly'] || $priceId === $plan['price_id_yearly']) {
                return $key;
            }
        }

        return 'starter';
    }

    /**
     * Subscribe a tenant to a plan.
     */
    public function subscribe(Tenant $tenant, string $planKey, string $paymentMethod, string $interval = 'monthly'): void
    {
        $plan = config("saas.plans.{$planKey}");

        if (!$plan) {
            throw new \InvalidArgumentException("Plan '{$planKey}' does not exist.");
        }

        $priceId = $interval === 'yearly' ? $plan['price_id_yearly'] : $plan['price_id_monthly'];

        $tenant->newSubscription('default', $priceId)
            ->create($paymentMethod);

        Log::info("Tenant {$tenant->id} subscribed to {$planKey} ({$interval})");
    }

    /**
     * Upgrade or downgrade a tenant's subscription.
     */
    public function changePlan(Tenant $tenant, string $newPlanKey, string $interval = 'monthly'): void
    {
        $plan = config("saas.plans.{$newPlanKey}");

        if (!$plan) {
            throw new \InvalidArgumentException("Plan '{$newPlanKey}' does not exist.");
        }

        $priceId = $interval === 'yearly' ? $plan['price_id_yearly'] : $plan['price_id_monthly'];

        $subscription = $tenant->subscription('default');

        if ($subscription) {
            $subscription->swap($priceId);
            Log::info("Tenant {$tenant->id} changed to {$newPlanKey} ({$interval})");
        }
    }

    /**
     * Cancel a tenant's subscription.
     */
    public function cancel(Tenant $tenant): void
    {
        $subscription = $tenant->subscription('default');

        if ($subscription) {
            $subscription->cancel();
            Log::info("Tenant {$tenant->id} cancelled subscription");
        }
    }

    /**
     * Resume a cancelled subscription.
     */
    public function resume(Tenant $tenant): void
    {
        $subscription = $tenant->subscription('default');

        if ($subscription && $subscription->onGracePeriod()) {
            $subscription->resume();
            Log::info("Tenant {$tenant->id} resumed subscription");
        }
    }

    /**
     * Get plan usage for a tenant.
     */
    public function getUsage(Tenant $tenant): array
    {
        $planKey = $this->getCurrentPlan($tenant);
        $limits  = config("saas.plans.{$planKey}.limits", []);

        return [
            'plan'   => $planKey,
            'trucks' => [
                'used'  => $tenant->trucks()->count(),
                'limit' => $limits['trucks'] ?? -1,
            ],
            'drivers' => [
                'used'  => $tenant->drivers()->count(),
                'limit' => $limits['drivers'] ?? -1,
            ],
            'documents' => [
                'used'  => $tenant->documents()->count(),
                'limit' => $limits['documents'] ?? -1,
            ],
            'users' => [
                'used'  => $tenant->users()->count(),
                'limit' => $limits['users'] ?? -1,
            ],
        ];
    }
}
