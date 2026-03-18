<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforcePlanLimits
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $resource): Response
    {
        $user = $request->user();

        if (!$user || !$user->tenant_id) {
            return $next($request);
        }

        $tenant = $user->tenant;
        $plan = $this->getTenantPlan($tenant);
        $limits = config("saas.plans.{$plan}.limits", []);

        $limit = $limits[$resource] ?? -1;

        // -1 means unlimited
        if ($limit === -1) {
            return $next($request);
        }

        $currentCount = $this->getResourceCount($tenant, $resource);

        if ($currentCount >= $limit) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => "You have reached the {$resource} limit ({$limit}) for your {$plan} plan. Please upgrade.",
                ], 403);
            }

            session()->flash('notification', [
                'title' => 'Plan Limit Reached',
                'body'  => "You have reached the {$resource} limit ({$limit}) for your " . ucfirst($plan) . " plan. Please upgrade to add more.",
                'status'=> 'danger',
            ]);

            return redirect()->back();
        }

        return $next($request);
    }

    protected function getTenantPlan($tenant): string
    {
        $subscription = $tenant->subscriptions()->active()->first();

        if (!$subscription) {
            return 'starter'; // default free-tier / starter
        }

        $priceId = $subscription->items->first()?->stripe_price;

        foreach (config('saas.plans') as $key => $plan) {
            if (
                $priceId === $plan['price_id_monthly'] ||
                $priceId === $plan['price_id_yearly']
            ) {
                return $key;
            }
        }

        return 'starter';
    }

    protected function getResourceCount($tenant, string $resource): int
    {
        return match ($resource) {
            'trucks'    => $tenant->trucks()->count(),
            'drivers'   => $tenant->drivers()->count(),
            'documents' => $tenant->documents()->count(),
            'users'     => $tenant->users()->count(),
            default     => 0,
        };
    }
}
