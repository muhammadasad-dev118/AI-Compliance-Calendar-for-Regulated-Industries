<?php

namespace App\Filament\Tenant\Pages;

use App\Services\SubscriptionService;
use BackedEnum;
use UnitEnum;
use Filament\Pages\Page;

class BillingPortal extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationLabel = 'Billing & Plans';

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected string $view = 'filament.pages.billing-portal';

    protected static ?string $title = 'Billing & Plans';

    public function getPlans(): array
    {
        $plans = config('saas.plans', []);
        
        // Add icons and colors for UI
        $uiMetadata = [
            'starter'    => ['icon' => 'heroicon-o-sparkles', 'color' => 'gray'],
            'pro'        => ['icon' => 'heroicon-o-bolt', 'color' => 'amber'],
            'enterprise' => ['icon' => 'heroicon-o-rocket-launch', 'color' => 'primary'],
        ];

        foreach ($plans as $key => &$plan) {
            $plan['icon']  = $uiMetadata[$key]['icon'] ?? 'heroicon-o-cube';
            $plan['color'] = $uiMetadata[$key]['color'] ?? 'primary';
        }

        return $plans;
    }

    public function getCurrentPlan(): string
    {
        $service = app(SubscriptionService::class);
        $tenant  = auth()->user()->tenant;

        return $tenant ? $service->getCurrentPlan($tenant) : 'starter';
    }

    public function getUsage(): array
    {
        $service = app(SubscriptionService::class);
        $tenant  = auth()->user()->tenant;

        return $tenant ? $service->getUsage($tenant) : [];
    }

    public function redirectToBillingPortal()
    {
        $tenant = auth()->user()->tenant;

        if ($tenant && $tenant->stripe_id) {
            return redirect($tenant->billingPortalUrl(
                route('filament.admin.pages.billing-portal')
            ));
        }

        session()->flash('notification', [
            'title'  => 'No Billing Account',
            'body'   => 'Please subscribe to a plan first.',
            'status' => 'warning',
        ]);
    }

    public function subscribeToPlan(string $planKey)
    {
        // In production, this would open a Stripe Checkout session
        $tenant = auth()->user()->tenant;
        $plan   = config("saas.plans.{$planKey}");

        if (!$plan) {
            return;
        }

        $checkoutUrl = $tenant->newSubscription('default', $plan['price_id_monthly'])
            ->allowPromotionCodes()
            ->checkout([
                'success_url' => route('filament.admin.pages.billing-portal') . '?success=1',
                'cancel_url'  => route('filament.admin.pages.billing-portal') . '?cancelled=1',
            ])->url;

        return redirect($checkoutUrl);
    }
}
