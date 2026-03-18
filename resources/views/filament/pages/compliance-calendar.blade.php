<x-filament-panels::page>
@php
    $summary = $this->getSummaryCounts();
    $upcoming = $this->getUpcomingDocuments();
    $overdue = $this->getOverdueDocuments();
    $startDate = $this->currentMonth->copy()->startOfMonth()->startOfWeek(\Carbon\Carbon::SUNDAY);
    $endDate = $this->currentMonth->copy()->endOfMonth()->endOfWeek(\Carbon\Carbon::SATURDAY);
    $events = $this->getEvents();
@endphp

<style>
    :root {
        --cal-danger: #ef4444;
        --cal-warning: #f59e0b;
        --cal-success: #10b981;
        --cal-info: #3b82f6;
    }

    .premium-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 1rem;
        transition: all 0.3s ease;
    }

    .premium-card:hover {
        border-color: rgba(255, 255, 255, 0.2);
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
    }

    .cal-grid {
        display: grid;
        grid-template-cols: repeat(7, 1fr);
        gap: 1px;
        background-color: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 0.75rem;
        overflow: hidden;
    }

    .cal-day-header {
        background: rgba(255, 255, 255, 0.05);
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        padding: 0.75rem 0.25rem;
        text-align: center;
    }

    .cal-day-cell {
        min-height: 120px;
        background: rgba(15, 15, 15, 1);
        padding: 0.75rem;
        transition: background 0.2s ease;
    }

    .cal-day-cell:hover {
        background: rgba(25, 25, 25, 1);
    }

    .cal-day-cell.other-month {
        opacity: 0.3;
        background: rgba(10, 10, 10, 1);
    }

    .event-pill {
        font-size: 0.65rem;
        font-weight: 600;
        padding: 2px 6px;
        border-radius: 0.25rem;
        margin-bottom: 3px;
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        border-left: 3px solid transparent;
    }

    .event-pill.danger { background: rgba(239, 68, 68, 0.15); color: #ef4444; border-left-color: #ef4444; }
    .event-pill.warning { background: rgba(245, 158, 11, 0.15); color: #f59e0b; border-left-color: #f59e0b; }
    .event-pill.success { background: rgba(16, 185, 129, 0.15); color: #10b981; border-left-color: #10b981; }
    .event-pill.info { background: rgba(59, 130, 246, 0.15); color: #3b82f6; border-left-color: #3b82f6; }

    .summary-card {
        padding: 1.5rem;
        border-radius: 1rem;
        position: relative;
        overflow: hidden;
    }

    .summary-card::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
        pointer-events: none;
    }

    .icon-box {
        width: 1.25rem !important;
        height: 1.25rem !important;
        min-width: 1.25rem !important;
        min-height: 1.25rem !important;
    }
    
    .giant-block-fix svg {
        width: 2.5rem !important;
        height: 2.5rem !important;
        display: inline-block;
        max-width: 100%;
    }

    .event-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 4px;
    }
</style>

<div class="space-y-8 overflow-x-hidden">
    {{-- Top Header Section --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-white italic">Fleet Compliance <span class="text-primary-500">Calendar</span></h1>
            <p class="text-gray-400 text-sm mt-1 uppercase tracking-widest font-bold opacity-70">Monitor your compliance roadmap in real-time</p>
        </div>
        <div class="flex items-center gap-3 bg-white/5 p-2 rounded-2xl border border-white/10">
            <h2 class="px-4 text-xl font-black text-white min-w-[180px] text-center">{{ $this->currentMonth->format('F Y') }}</h2>
            <div class="flex gap-1">
                <x-filament::button wire:click="previousMonth" color="gray" size="sm" class="rounded-xl" icon="heroicon-m-chevron-left" />
                <x-filament::button wire:click="nextMonth" color="gray" size="sm" class="rounded-xl" icon="heroicon-m-chevron-right" />
            </div>
        </div>
    </div>

    {{-- Summary stats grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach([
            ['label' => 'Overdue', 'count' => $summary['overdue'], 'color' => 'danger', 'icon' => 'heroicon-o-exclamation-circle', 'iconColor' => '#ef4444'],
            ['label' => 'Due < 7d', 'count' => $summary['this_week'], 'color' => 'warning', 'icon' => 'heroicon-o-clock', 'iconColor' => '#f59e0b'],
            ['label' => 'Due 30d', 'count' => $summary['this_month'], 'color' => 'info', 'icon' => 'heroicon-o-calendar', 'iconColor' => '#3b82f6'],
            ['label' => 'Valid', 'count' => $summary['valid'], 'color' => 'success', 'icon' => 'heroicon-o-check-circle', 'iconColor' => '#10b981'],
        ] as $stat)
        <div class="summary-card flex items-center justify-between border border-white/10 bg-white/5 rounded-2xl p-6 group hover:border-primary-500/50 transition-all duration-300">
            <div>
                <p class="text-[10px] font-black uppercase text-gray-500 tracking-widest mb-1">{{ $stat['label'] }}</p>
                <p class="text-4xl font-black text-white">{{ $stat['count'] }}</p>
            </div>
            <div class="text-gray-400 group-hover:text-primary-500 transition-colors" style="width: 2.5rem; height: 2.5rem;">
                <x-filament::icon :icon="$stat['icon']" style="width: 2.5rem; height: 2.5rem;" />
            </div>
        </div>
        @endforeach
    </div>

    {{-- Calendar Main Grid --}}
    <div class="premium-card p-6 border-white/5">
        <div class="cal-grid">
            @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $d)
                <div class="cal-day-header">{{ $d }}</div>
            @endforeach

            @for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay())
                @php
                    $inMonth  = $date->month === $this->currentMonth->month;
                    $isToday  = $date->isToday();
                    $dayEvts  = $events->get($date->toDateString(), collect());
                @endphp
                <div class="cal-day-cell {{ !$inMonth ? 'other-month' : '' }}">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-black {{ $isToday ? 'bg-primary-500 text-white w-7 h-7 flex items-center justify-center rounded-lg shadow-lg shadow-primary-500/30' : 'text-gray-500' }}">
                            {{ $date->format('j') }}
                        </span>
                        @if($isToday)
                            <span class="text-[10px] uppercase font-black text-primary-500 tracking-tighter">Today</span>
                        @endif
                    </div>
                    <div class="space-y-1">
                        @foreach($dayEvts as $event)
                            <div class="event-pill {{ $event['color'] }}" title="{{ $event['title'] }}">
                                {{ $event['title'] }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endfor
        </div>
    </div>

    {{-- Detailed Lists Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Upcoming Renewal Feed --}}
        <div class="premium-card overflow-hidden">
            <div class="px-6 py-4 border-b border-white/10 bg-white/5 flex items-center justify-between">
                <h3 class="text-sm font-black text-blue-400 uppercase tracking-widest flex items-center gap-2">
                    <x-filament::icon icon="heroicon-o-bolt" class="h-4 w-4" /> Upcoming Renewals (30d)
                </h3>
            </div>
            <div class="divide-y divide-white/5">
                @if(count($upcoming) > 0)
                    @foreach($upcoming as $doc)
                    <div class="px-6 py-4 flex items-center justify-between hover:bg-white/5 transition-colors group">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-500">
                                 <x-filament::icon icon="heroicon-o-document-text" class="h-5 w-5" />
                            </div>
                            <div>
                                <p class="text-sm font-bold text-white group-hover:text-blue-400 transition-colors">{{ $doc->name }}</p>
                                <p class="text-xs text-gray-500 font-bold uppercase tracking-tighter opacity-60">{{ $doc->category }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-black text-white">{{ $doc->expiry_date->format('M d') }}</p>
                            <p class="text-[10px] text-blue-500/70 border border-blue-500/20 px-2 py-0.5 rounded-full font-black uppercase tracking-widest mt-1">
                                In {{ $doc->expiry_date->diffInDays(now()) }} Days
                            </p>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="px-6 py-12 text-center text-gray-600 italic text-sm">No upcoming renewals.</div>
                @endif
            </div>
        </div>

        {{-- Overdue Warnings (formerly Critical Overdue) --}}
        <div class="premium-card overflow-hidden">
            <div class="px-6 py-4 border-b border-white/10 bg-white/5 flex items-center justify-between">
                <h3 class="text-sm font-black text-red-500 uppercase tracking-widest flex items-center gap-2">
                    <x-filament::icon icon="heroicon-o-exclamation-triangle" class="h-4 w-4" /> Overdue Warnings
                </h3>
            </div>
            <div class="divide-y divide-white/5">
                @if(count($overdue) > 0)
                    @foreach($overdue as $doc)
                    <div class="px-6 py-4 flex items-center justify-between hover:bg-white/5 transition-colors group">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-red-500/10 flex items-center justify-center text-red-500">
                                <x-filament::icon icon="heroicon-o-fire" class="h-5 w-5" />
                            </div>
                            <div>
                                <p class="text-sm font-bold text-white group-hover:text-red-500 transition-colors">{{ $doc->name }}</p>
                                <p class="text-xs text-gray-500 font-bold uppercase tracking-tighter opacity-60">{{ $doc->category }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-black text-red-500">{{ $doc->expiry_date->format('M d') }}</p>
                            <p class="text-[10px] text-red-500 font-black uppercase tracking-widest mt-1">
                                {{ $doc->expiry_date->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="px-6 py-12 text-center text-gray-600 italic text-sm">No overdue documents. Great work!</div>
                @endif
            </div>
        </div>
    </div>

    {{-- Legend --}}
    <div class="premium-card p-6">
        <h4 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-4">Legend:</h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="flex items-center gap-3 bg-red-500/10 border border-red-500/20 px-4 py-2 rounded-xl">
                <span class="event-dot bg-red-500"></span>
                <span class="text-xs font-bold text-red-500 uppercase">Overdue</span>
            </div>
            <div class="flex items-center gap-3 bg-amber-500/10 border border-amber-500/20 px-4 py-2 rounded-xl">
                <span class="event-dot bg-amber-500"></span>
                <span class="text-xs font-bold text-amber-500 uppercase">Due Soon (&lt;7d)</span>
            </div>
            <div class="flex items-center gap-3 bg-green-500/10 border border-green-500/20 px-4 py-2 rounded-xl">
                <span class="event-dot bg-green-500"></span>
                <span class="text-xs font-bold text-green-500 uppercase">Valid</span>
            </div>
            <div class="flex items-center gap-3 bg-blue-500/10 border border-blue-500/20 px-4 py-2 rounded-xl">
                <span class="event-dot bg-blue-500"></span>
                <span class="text-xs font-bold text-blue-500 uppercase">Alert</span>
            </div>
        </div>
    </div>
</div>

</x-filament-panels::page>

