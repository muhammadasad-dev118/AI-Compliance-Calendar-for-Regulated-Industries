<?php

namespace App\Filament\Tenant\Pages;

use App\Models\Alert;
use App\Models\Document;
use BackedEnum;
use Carbon\Carbon;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class ComplianceCalendar extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Compliance Calendar';

    protected string $view = 'filament.pages.compliance-calendar';

    protected static ?string $title = 'Fleet Compliance Calendar';

    public Carbon $currentMonth;

    public function mount(): void
    {
        $this->currentMonth = now()->startOfMonth();
    }

    public function getEvents(): Collection
    {
        $start = $this->currentMonth->copy()->startOfMonth();
        $end   = $this->currentMonth->copy()->endOfMonth();

        $documents = Document::whereBetween('expiry_date', [$start, $end])
            ->with('complianceItem')
            ->get()
            ->map(fn($doc) => [
                'id'    => "doc-{$doc->id}",
                'title' => "{$doc->name}",
                'date'  => $doc->expiry_date,
                'color' => $doc->expiry_date->isPast() ? 'danger' : ($doc->expiry_date->diffInDays(now()) <= 7 ? 'warning' : 'success'),
                'type'  => 'Document',
                'badge' => ucfirst($doc->category ?? 'document'),
            ]);

        $alerts = Alert::whereBetween('due_date', [$start, $end])
            ->with('complianceItem')
            ->get()
            ->map(fn($alert) => [
                'id'    => "alert-{$alert->id}",
                'title' => optional($alert->complianceItem)->name . ' Due',
                'date'  => $alert->due_date,
                'color' => $alert->due_date->isPast() ? 'danger' : 'info',
                'type'  => 'Alert',
                'badge' => ucfirst($alert->status),
            ]);

        return $documents->concat($alerts)
            ->groupBy(fn($event) => Carbon::parse($event['date'])->toDateString());
    }

    /** Upcoming renewals in next 30 days */
    public function getUpcomingDocuments(): Collection
    {
        return Document::where('expiry_date', '>=', now())
            ->where('expiry_date', '<=', now()->addDays(30))
            ->orderBy('expiry_date')
            ->limit(8)
            ->get();
    }

    /** Overdue documents */
    public function getOverdueDocuments(): Collection
    {
        return Document::where('expiry_date', '<', now())
            ->where('status', '!=', 'expired')
            ->orderBy('expiry_date')
            ->limit(8)
            ->get();
    }

    /** Summary counts */
    public function getSummaryCounts(): array
    {
        return [
            'overdue'  => Document::where('expiry_date', '<', now())->count(),
            'this_week'=> Document::whereBetween('expiry_date', [now(), now()->addDays(7)])->count(),
            'this_month'=> Document::whereBetween('expiry_date', [now(), now()->addDays(30)])->count(),
            'valid'    => Document::where('expiry_date', '>=', now()->addDays(30))->count(),
        ];
    }

    public function nextMonth(): void
    {
        $this->currentMonth = $this->currentMonth->copy()->addMonth();
    }

    public function previousMonth(): void
    {
        $this->currentMonth = $this->currentMonth->copy()->subMonth();
    }
}


