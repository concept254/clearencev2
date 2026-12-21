<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationEvent;
use App\Models\LegacyEnquiry;
use App\Models\LegacyOrder;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $counts = Application::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');
        $closed = [ApplicationStatus::Completed->value, ApplicationStatus::Cancelled->value];

        // Last 12 months: received vs completed
        $months = collect(range(11, 0))->map(fn ($i) => now()->subMonths($i)->startOfMonth());
        $received = Application::where('submitted_at', '>=', $months->first())->get(['submitted_at'])->groupBy(fn ($a) => $a->submitted_at->format('Y-m'));
        $completed = Application::whereNotNull('completed_at')->where('completed_at', '>=', $months->first())->get(['completed_at'])->groupBy(fn ($a) => $a->completed_at->format('Y-m'));

        // Last 14 days sparkline
        $days = collect(range(13, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
        $daily = Application::where('submitted_at', '>=', $days->first())->get(['submitted_at'])->groupBy(fn ($a) => $a->submitted_at->format('Y-m-d'));

        $byCountry = DB::table('applications')
            ->join('services', 'services.id', '=', 'applications.service_id')
            ->join('countries', 'countries.id', '=', 'services.country_id')
            ->selectRaw('countries.name as name, countries.iso2 as iso, count(*) as c')
            ->groupBy('countries.name', 'countries.iso2')->orderByDesc('c')->limit(8)->get();

        $byService = DB::table('applications')
            ->join('services', 'services.id', '=', 'applications.service_id')
            ->selectRaw('services.title as title, count(*) as c')->groupBy('services.title')->orderByDesc('c')->limit(6)->get();

        $avgDays = Application::whereNotNull('completed_at')->whereNotNull('submitted_at')->latest('completed_at')->limit(200)->get(['submitted_at', 'completed_at'])
            ->avg(fn ($a) => $a->submitted_at->diffInHours($a->completed_at) / 24);

        $total = Application::count();

        return Inertia::render('Admin/Dashboard', [
            'kpis' => [
                'total' => $total,
                'new_week' => Application::where('submitted_at', '>=', now()->subDays(7))->count(),
                'open' => Application::whereNotIn('status', $closed)->count(),
                'awaiting_docs' => (int) ($counts[ApplicationStatus::DocumentsRequested->value] ?? 0),
                'completed' => (int) ($counts[ApplicationStatus::Completed->value] ?? 0),
                'unassigned' => Application::whereNull('assigned_to')->whereNotIn('status', $closed)->count(),
                'applicants' => User::where('role', 'applicant')->count(),
                'subscribers' => Subscriber::whereNull('unsubscribed_at')->count(),
                'avg_days' => $avgDays ? round($avgDays, 1) : null,
                'with_service' => Application::whereNotNull('service_id')->count(),
            ],
            'sparkline' => $days->map(fn ($d) => count($daily[$d->format('Y-m-d')] ?? []))->values(),
            'by_status' => collect(ApplicationStatus::cases())->map(fn ($s) => [
                'label' => $s->label(), 'color' => $s->color(), 'count' => (int) ($counts[$s->value] ?? 0),
            ])->values(),
            'monthly' => $months->map(fn ($m) => [
                'label' => $m->format('M'), 'received' => count($received[$m->format('Y-m')] ?? []), 'completed' => count($completed[$m->format('Y-m')] ?? []),
            ])->values(),
            'by_country' => $byCountry->map(fn ($r) => ['name' => $r->name, 'iso' => $r->iso, 'count' => (int) $r->c])->values(),
            'by_service' => $byService->map(fn ($r) => ['name' => $r->title, 'count' => (int) $r->c])->values(),
            'latest' => Application::with('service.country')->latest('submitted_at')->limit(8)->get()->map(fn ($a) => [
                'id' => $a->id, 'reference' => $a->reference, 'name' => $a->full_name, 'iso' => $a->service?->country?->iso2,
                'service' => $a->service?->title ?? ($a->subject ?: 'General enquiry'),
                'status_label' => $a->status->label(), 'status_color' => $a->status->color(), 'at' => $a->submitted_at?->diffForHumans(),
            ]),
            'activity' => ApplicationEvent::with(['application', 'user'])->latest()->limit(8)->get()->map(fn ($e) => [
                'id' => $e->id, 'application_id' => $e->application_id, 'reference' => $e->application?->reference,
                'label' => $e->status ? (ApplicationStatus::tryFrom($e->status)?->label() ?? $e->status) : 'Note',
                'note' => $e->note, 'by' => $e->user?->name, 'at' => $e->created_at->diffForHumans(),
            ]),
            'legacy' => ['enquiries' => LegacyEnquiry::count(), 'orders' => LegacyOrder::count()],
        ]);
    }
}
