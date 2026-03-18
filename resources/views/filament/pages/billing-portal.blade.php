<x-filament-panels::page>
@php
    $plans       = $this->getPlans();
    $currentPlan = $this->getCurrentPlan();
    $usage       = $this->getUsage();
@endphp

<div class="space-y-10">
    {{-- Usage Overview Section --}}
    @if(!empty($usage))
    <section>
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h3 class="text-xl font-bold tracking-tight text-gray-950 dark:text-white">Plan Usage</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Monitoring your current <span class="font-semibold text-amber-600 dark:text-amber-400">{{ ucfirst($usage['plan']) }}</span> plan limits.</p>
            </div>
            <div class="hidden sm:block">
               <x-filament::badge color="amber" size="lg" icon="heroicon-m-shield-check">
                   {{ ucfirst($usage['plan']) }} Active
               </x-filament::badge>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach(['trucks','drivers','documents','users'] as $res)
                @php
                    $used  = $usage[$res]['used'] ?? 0;
                    $limit = $usage[$res]['limit'] ?? -1;
                    $pct   = $limit > 0 ? min(100, round($used / $limit * 100)) : 0;
                    
                    $resIcons = [
                        'trucks' => 'heroicon-o-truck',
                        'drivers' => 'heroicon-o-identification',
                        'documents' => 'heroicon-o-document-duplicate',
                        'users' => 'heroicon-o-users',
                    ];
                @endphp
                <x-filament::section compact shadow="sm" class="!bg-white/50 dark:!bg-white/5 backdrop-blur-sm border-gray-200 dark:border-white/10">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="p-2 rounded-lg bg-gray-100 dark:bg-white/5 text-gray-600 dark:text-gray-400">
                            <x-filament::icon :icon="$resIcons[$res]" class="h-5 w-5" />
                        </div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ ucfirst($res) }}</span>
                    </div>
                    
                    <div class="flex items-baseline gap-1">
                        <span class="text-2xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $used }}</span>
                        <span class="text-sm text-gray-400 dark:text-gray-500">/ {{ $limit < 0 ? 'Unlimited' : $limit }}</span>
                    </div>

                    @if($limit > 0)
                        <div class="mt-3">
                            <div class="flex justify-between text-[10px] font-bold mb-1 uppercase tracking-tighter">
                                <span class="{{ $pct > 90 ? 'text-danger-600' : 'text-gray-400' }}">{{ $pct }}% Used</span>
                                <span class="text-gray-400">{{ $limit - $used }} Remaining</span>
                            </div>
                            <div class="h-1.5 w-full rounded-full bg-gray-100 dark:bg-white/10 overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-700 ease-out {{ $pct > 90 ? 'bg-danger-500' : ($pct > 70 ? 'bg-amber-500' : 'bg-primary-500') }}" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @else
                        <div class="mt-4 text-[10px] font-medium text-gray-400 uppercase tracking-widest">No limit enforced</div>
                    @endif
                </x-filament::section>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Plans Grid Section --}}
    <section>
        <div class="mb-4">
            <h3 class="text-xl font-bold tracking-tight text-gray-950 dark:text-white">Upgrade Your Experience</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">Choose a plan that scales with your business needs.</p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            @foreach($plans as $key => $plan)
                @php
                    $isCurrent = $currentPlan === $key;
                    $color = $plan['color'];
                @endphp
                <div @class([
                    'relative flex flex-col rounded-3xl p-8 transition-all duration-300',
                    'bg-white dark:bg-white/5 ring-1 ring-gray-200 dark:ring-white/10 shadow-sm' => !$isCurrent,
                    'bg-white dark:bg-primary-500/5 ring-2 ring-primary-500 dark:ring-primary-500 shadow-xl shadow-primary-500/10 scale-[1.02] z-10' => $isCurrent,
                ])>
                    @if($isCurrent)
                        <div class="absolute -top-4 left-1/2 -translate-x-1/2">
                            <x-filament::badge color="primary" size="sm" class="shadow-sm">Current Active Plan</x-filament::badge>
                        </div>
                    @endif

                    <div class="flex items-center gap-4 mb-6">
                        <div @class([
                            'p-3 rounded-2xl shadow-inner',
                            'bg-gray-50 dark:bg-white/5 text-gray-600 dark:text-gray-400' => !$isCurrent,
                            'bg-primary-50 dark:bg-primary-500/20 text-primary-600 dark:text-primary-400' => $isCurrent,
                        ])>
                            <x-filament::icon :icon="$plan['icon']" class="h-8 w-8" />
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-gray-950 dark:text-white">{{ $plan['name'] }}</h4>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ $plan['price_monthly'] > 0 ? 'Professional Tier' : 'Getting Started' }}</p>
                        </div>
                    </div>

                    <div class="mb-8">
                        <div class="flex items-baseline gap-1">
                            <span class="text-5xl font-black tracking-tighter text-gray-950 dark:text-white">${{ $plan['price_monthly'] }}</span>
                            <span class="text-lg font-medium text-gray-500 dark:text-gray-400">/mo</span>
                        </div>
                    </div>

                    <div class="space-y-4 mb-8 flex-grow">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">What's included</span>
                        <ul class="space-y-3">
                            @foreach($plan['features'] as $feature)
                                <li class="flex items-start gap-3 text-sm text-gray-600 dark:text-gray-300">
                                    <x-filament::icon icon="heroicon-m-check-circle" class="h-5 w-5 text-success-500 flex-shrink-0" />
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="pt-6 border-t border-gray-100 dark:border-white/5 mt-auto">
                        <div class="grid grid-cols-2 gap-3 mb-6 text-[11px] font-semibold text-gray-500 dark:text-gray-400">
                             <div class="flex items-center gap-2">
                                 <x-filament::icon icon="heroicon-o-truck" class="h-3.5 w-3.5" />
                                 {{ $plan['limits']['trucks'] < 0 ? 'Unlimited' : $plan['limits']['trucks'] }} Trucks
                             </div>
                             <div class="flex items-center gap-2">
                                 <x-filament::icon icon="heroicon-o-users" class="h-3.5 w-3.5" />
                                 {{ $plan['limits']['users'] < 0 ? 'Unlimited' : $plan['limits']['users'] }} Users
                             </div>
                        </div>

                        @if($isCurrent)
                            <x-filament::button color="gray" disabled class="w-full !rounded-2xl py-3">
                                Active Subscription
                            </x-filament::button>
                        @else
                            <x-filament::button wire:click="subscribeToPlan('{{ $key }}')" color="primary" class="w-full !rounded-2xl py-3 shadow-lg shadow-primary-500/20">
                                {{ $currentPlan === 'starter' ? 'Upgrade Now' : 'Switch Package' }}
                            </x-filament::button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Billing Management Section --}}
    <x-filament::section class="!bg-primary-500/[0.03] border-dashed border-2 border-primary-500/20 rounded-3xl">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="hidden sm:flex h-16 w-16 items-center justify-center rounded-2xl bg-white dark:bg-white/5 shadow-sm ring-1 ring-gray-200 dark:ring-white/10">
                     <x-filament::icon icon="heroicon-o-credit-card" class="h-8 w-8 text-primary-500" />
                </div>
                <div>
                    <h4 class="text-lg font-bold text-gray-950 dark:text-white">Detailed Billing Management</h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400 max-w-md">Update your payment methods, download past invoices, or update your tax information via the secure Stripe Billing Portal.</p>
                </div>
            </div>
            <div>
                <x-filament::button wire:click="redirectToBillingPortal" color="primary" outline icon="heroicon-m-arrow-top-right-on-square" class="!rounded-2xl">
                    Open Self-Service Portal
                </x-filament::button>
            </div>
        </div>
    </x-filament::section>
</div>

</x-filament-panels::page>
