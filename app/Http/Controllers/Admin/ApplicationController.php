<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Service;
use App\Models\User;
use App\Services\Notifier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class ApplicationController extends Controller
{
    private function filtered(Request $request)
    {
        $q = Application::query()->with(['service.country', 'assignee']);

        if ($term = trim((string) $request->query('search'))) {
            $q->where(fn ($w) => $w->where('reference', 'like', "%{$term}%")->orWhere('full_name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%"));
        }
        if ($s = $request->query('status')) {
            $q->where('status', $s);
        }
        if ($sv = $request->query('service')) {
            $sv === 'none' ? $q->whereNull('service_id') : $q->where('service_id', $sv);
        }
        if ($as = $request->query('assigned')) {
            $as === 'none' ? $q->whereNull('assigned_to') : $q->where('assigned_to', $as === 'me' ? auth()->id() : $as);
        }

        return $q->latest('submitted_at');
    }

    public function index(Request $request)
    {
        $rows = $this->filtered($request)->paginate(20)->withQueryString()->through(fn ($a) => [
            'id' => $a->id,
            'reference' => $a->reference,
            'name' => $a->full_name,
            'email' => $a->email,
            'service' => $a->service?->title ?? ($a->subject ?: 'General enquiry'),
            'iso' => $a->service?->country?->iso2,
            'status_label' => $a->status->label(),
            'status_color' => $a->status->color(),
            'assignee' => $a->assignee?->name,
            'at' => $a->submitted_at?->format('j M Y'),
        ]);

        return Inertia::render('Admin/Applications/Index', [
            'rows' => $rows,
            'filters' => $request->only(['search', 'status', 'service', 'assigned']),
            'statuses' => collect(ApplicationStatus::cases())->map(fn ($s) => ['value' => $s->value, 'label' => $s->label()]),
            'services' => Service::orderBy('title')->get(['id', 'title']),
            'staff' => $this->staff(),
        ]);
    }

    public function show(Application $application)
    {
        $application->load(['service.country', 'user', 'events.user', 'documents', 'messages.user', 'assignee']);

        return Inertia::render('Admin/Applications/Show', [
            'application' => [
                'id' => $application->id,
                'reference' => $application->reference,
                'title' => $application->service?->title ?? ($application->subject ?: 'General enquiry'),
                'iso' => $application->service?->country?->iso2,
                'service_slug' => $application->service?->slug,
                'status' => $application->status->value,
                'status_label' => $application->status->label(),
                'status_color' => $application->status->color(),
                'full_name' => $application->full_name,
                'email' => $application->email,
                'phone' => $application->phone,
                'location' => $application->location,
                'subject' => $application->subject,
                'message' => $application->message,
                'has_account' => (bool) $application->user_id,
                'assigned_to' => $application->assigned_to,
                'courier_name' => $application->courier_name,
                'courier_tracking' => $application->courier_tracking,
                'submitted_at' => $application->submitted_at?->format('j M Y, H:i'),
            ],
            'progress' => $application->progress(),
            'details' => collect($application->form_data ?? [])->except('source')->filter()->map(fn ($v, $k) => ['label' => ucfirst(str_replace('_', ' ', $k)), 'value' => $v])->values(),
            'statuses' => collect(ApplicationStatus::cases())->map(fn ($s) => ['value' => $s->value, 'label' => $s->label()]),
            'staff' => $this->staff(),
            'events' => $application->events->map(fn ($e) => [
                'id' => $e->id,
                'label' => $e->status ? ApplicationStatus::tryFrom($e->status)?->label() : null,
                'note' => $e->note, 'public' => (bool) $e->is_public,
                'by' => $e->user?->name, 'at' => $e->created_at->format('j M Y, H:i'),
            ]),
            'documents' => $application->documents->map(fn ($d) => [
                'id' => $d->id, 'label' => $d->label, 'name' => $d->original_name, 'status' => $d->status,
                'review_note' => $d->review_note, 'size' => round($d->size / 1024) . ' KB',
            ]),
            'messages' => $application->messages->map(fn ($m) => [
                'id' => $m->id, 'body' => $m->body, 'internal' => (bool) $m->is_internal,
                'author' => $m->user?->name ?? 'Guest', 'staff' => (bool) $m->user?->isAdmin(), 'at' => $m->created_at->format('j M Y, H:i'),
            ]),
        ]);
    }

    public function status(Request $request, Application $application, Notifier $notifier)
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(ApplicationStatus::class)],
            'note' => 'nullable|string|max:2000',
            'is_public' => 'boolean',
            'notify' => 'boolean',
        ]);

        $status = ApplicationStatus::from($data['status']);
        $public = $request->boolean('is_public', true);
        $application->changeStatus($status, $data['note'] ?? null, $request->user(), $public);

        if ($public && $request->boolean('notify', true)) {
            $notifier->statusChanged($application->fresh('service'), $data['note'] ?? null);
        }

        return back()->with('success', 'Status updated to "' . $status->label() . '".');
    }

    public function details(Request $request, Application $application)
    {
        $data = $request->validate([
            'assigned_to' => 'nullable|exists:users,id',
            'courier_name' => 'nullable|string|max:120',
            'courier_tracking' => 'nullable|string|max:120',
        ]);
        $application->update($data);

        return back()->with('success', 'Details saved.');
    }

    public function document(Request $request, ApplicationDocument $document, Notifier $notifier)
    {
        $data = $request->validate(['status' => 'required|in:pending,approved,rejected', 'review_note' => 'nullable|string|max:500']);
        $document->update($data);

        $app = $document->application;
        if ($data['status'] === 'rejected') {
            $body = 'Your document "' . $document->label . '" could not be accepted.' . (! empty($data['review_note']) ? ' Reason: ' . $data['review_note'] : '') . ' Please upload a new copy.';
            $message = $app->messages()->create(['user_id' => $request->user()->id, 'body' => $body]);
            $notifier->messageToApplicant($app, $message);
        }

        return back()->with('success', 'Document marked ' . $data['status'] . '.');
    }

    public function message(Request $request, Application $application, Notifier $notifier)
    {
        $data = $request->validate(['body' => 'required|string|max:3000', 'internal' => 'boolean']);
        $message = $application->messages()->create([
            'user_id' => $request->user()->id, 'body' => $data['body'], 'is_internal' => $request->boolean('internal'),
        ]);
        if (! $message->is_internal) {
            $notifier->messageToApplicant($application, $message);
        }

        return back()->with('success', $message->is_internal ? 'Internal note saved.' : 'Message sent.');
    }

    public function destroy(Application $application)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);
        $application->delete();

        return redirect('/admin/applications')->with('success', 'Application deleted.');
    }

    public function export(Request $request)
    {
        $query = $this->filtered($request);

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Reference', 'Date', 'Name', 'Email', 'Phone', 'Applying from', 'Service', 'Status', 'Assigned to']);
            $query->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $a) {
                    fputcsv($out, [$a->reference, $a->submitted_at?->format('Y-m-d H:i'), $a->full_name, $a->email, $a->phone, $a->location,
                        $a->service?->title ?? $a->subject, $a->status->label(), $a->assignee?->name]);
                }
            });
            fclose($out);
        }, 'applications-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv']);
    }

    private function staff()
    {
        return User::whereIn('role', ['staff', 'super_admin'])->orderBy('name')->get(['id', 'name']);
    }
}
