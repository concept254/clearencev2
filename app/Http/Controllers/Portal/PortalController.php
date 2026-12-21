<?php

namespace App\Http\Controllers\Portal;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\ApplyController;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\UserDocument;
use App\Services\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class PortalController extends Controller
{
    public const PROFILE_FIELDS = [
        'name', 'phone', 'alt_phone', 'about', 'profession', 'company', 'date_of_birth', 'nationality', 'id_number', 'maiden_name',
        'address_line1', 'address_line2', 'city', 'province', 'postal_code', 'country',
    ];

    public function dashboard(Request $request)
    {
        $user = $request->user();
        $all = $user->applications()->with(['service.country', 'events'])->latest()->get();

        $apps = $all->map(fn ($a) => [
            'id' => $a->id,
            'reference' => $a->reference,
            'title' => $a->service?->title ?? ($a->subject ?: 'General enquiry'),
            'iso' => $a->service?->country?->iso2,
            'status' => $a->status->value,
            'status_label' => $a->status->label(),
            'status_color' => $a->status->color(),
            'progress' => $a->progress(),
            'submitted_at' => $a->submitted_at?->format('j M Y'),
            'updated_at' => $a->updated_at->diffForHumans(),
        ]);

        $closed = [ApplicationStatus::Completed, ApplicationStatus::Cancelled];

        return Inertia::render('Portal/Dashboard', [
            'applications' => $apps,
            'stats' => [
                'total' => $all->count(),
                'active' => $all->filter(fn ($a) => ! in_array($a->status, $closed, true))->count(),
                'completed' => $all->where('status', ApplicationStatus::Completed)->count(),
                'docs' => $user->documents()->count(),
            ],
            'completion' => $user->profileCompletion(),
            'avatar' => $user->avatar_url,
            'first_name' => explode(' ', trim($user->name))[0],
        ]);
    }

    public function show(Request $request, Application $application)
    {
        abort_unless($application->user_id === $request->user()->id, 404);
        $application->load(['service.country', 'service.requirements', 'events', 'documents.requirement', 'messages.user']);

        return Inertia::render('Portal/ApplicationShow', [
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
                'location' => $application->location,
                'message' => $application->message,
                'courier_name' => $application->courier_name,
                'courier_tracking' => $application->courier_tracking,
                'submitted_at' => $application->submitted_at?->format('j M Y, H:i'),
            ],
            'progress' => $application->progress(),
            'events' => $application->events->where('is_public', true)->values()->map(fn ($e) => [
                'id' => $e->id,
                'label' => $e->status ? ApplicationStatus::tryFrom($e->status)?->label() : null,
                'note' => $e->note,
                'at' => $e->created_at->format('j M Y, H:i'),
            ]),
            'documents' => $application->documents->map(fn ($d) => [
                'id' => $d->id, 'label' => $d->label, 'name' => $d->original_name, 'status' => $d->status,
                'review_note' => $d->review_note, 'size' => round($d->size / 1024) . ' KB',
            ]),
            'requirements' => $application->service?->requirements->map(fn ($r) => [
                'id' => $r->id, 'label' => $r->label, 'required' => (bool) $r->is_required,
                'uploaded' => $application->documents->contains('service_requirement_id', $r->id),
            ]) ?? [],
            'messages' => $application->messages->where('is_internal', false)->values()->map(fn ($m) => [
                'id' => $m->id, 'body' => $m->body, 'mine' => $m->user_id === $request->user()->id,
                'author' => $m->user?->name ?? 'Team', 'at' => $m->created_at->format('j M Y, H:i'),
            ]),
        ]);
    }

    public function upload(Request $request, Application $application)
    {
        abort_unless($application->user_id === $request->user()->id, 404);

        $request->validate([
            'files' => 'required|array|max:10',
            'files.*' => 'file|max:8192|mimes:pdf,jpg,jpeg,png,webp',
            'requirement_id' => 'nullable|integer',
        ]);

        $label = 'Supporting document';
        $reqId = null;
        if ($request->filled('requirement_id')) {
            $req = $application->service?->requirements()->find($request->integer('requirement_id'));
            $reqId = $req?->id;
            $label = $req?->label ?? $label;
        }
        foreach ($request->file('files') as $upload) {
            ApplyController::storeDocument($application, $upload, $label, $reqId, $request->user()->id);
        }
        $application->events()->create([
            'user_id' => $request->user()->id, 'note' => 'Applicant uploaded ' . count($request->file('files')) . ' document(s)', 'is_public' => false,
        ]);

        return back()->with('success', 'Documents uploaded.');
    }

    public function message(Request $request, Application $application, Notifier $notifier)
    {
        abort_unless($application->user_id === $request->user()->id, 404);
        $data = $request->validate(['body' => 'required|string|max:3000']);

        $message = $application->messages()->create(['user_id' => $request->user()->id, 'body' => $data['body']]);
        $notifier->messageToAdmin($application, $message);

        return back()->with('success', 'Message sent.');
    }

    // ------------------------------------------------------------------ profile

    public function profile(Request $request)
    {
        $u = $request->user();

        return Inertia::render('Portal/Profile', [
            'profile' => collect(self::PROFILE_FIELDS)->mapWithKeys(fn ($f) => [$f => $f === 'date_of_birth' ? $u->date_of_birth?->format('Y-m-d') : $u->{$f}])->all()
                + ['email' => $u->email, 'avatar_url' => $u->avatar_url],
            'completion' => $u->profileCompletion(),
            'member_since' => $u->created_at->format('F Y'),
            'documents' => $u->documents()->latest()->get()->map(fn ($d) => [
                'id' => $d->id, 'label' => $d->label, 'name' => $d->original_name, 'size' => round($d->size / 1024) . ' KB', 'added' => $d->created_at->format('j M Y'),
            ]),
            'stats' => [
                'applications' => $u->applications()->count(),
                'completed' => $u->applications()->where('status', ApplicationStatus::Completed->value)->count(),
            ],
        ]);
    }

    public function updateProfile(Request $request)
    {
        $u = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'nullable|string|max:40',
            'alt_phone' => 'nullable|string|max:40',
            'about' => 'nullable|string|max:1500',
            'profession' => 'nullable|string|max:120',
            'company' => 'nullable|string|max:120',
            'date_of_birth' => 'nullable|date|before:today',
            'nationality' => 'nullable|string|max:80',
            'id_number' => 'nullable|string|max:60',
            'maiden_name' => 'nullable|string|max:120',
            'address_line1' => 'nullable|string|max:190',
            'address_line2' => 'nullable|string|max:190',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|max:3072',
            'remove_avatar' => 'boolean',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        foreach (self::PROFILE_FIELDS as $f) {
            if (array_key_exists($f, $data)) {
                $u->{$f} = $data[$f] === '' ? null : $data[$f];
            }
        }
        if ($request->hasFile('avatar')) {
            $u->avatar = $request->file('avatar')->store('avatars', 'public');
        } elseif ($request->boolean('remove_avatar')) {
            $u->avatar = null;
        }
        if (! empty($data['password'])) {
            $u->password = $data['password'];
        }
        $u->save();

        return back()->with('success', 'Profile saved.');
    }

    public function storeDocument(Request $request)
    {
        $data = $request->validate([
            'label' => 'required|string|max:120',
            'file' => 'required|file|max:8192|mimes:pdf,jpg,jpeg,png,webp',
        ]);
        $file = $request->file('file');
        $request->user()->documents()->create([
            'label' => $data['label'],
            'path' => $file->store('user-documents/' . $request->user()->id, 'local'),
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);

        return back()->with('success', 'Document saved to your profile.');
    }

    public function showDocument(Request $request, UserDocument $document)
    {
        abort_unless($document->user_id === $request->user()->id, 404);

        return Storage::disk('local')->response($document->path, $document->original_name);
    }

    public function destroyDocument(Request $request, UserDocument $document)
    {
        abort_unless($document->user_id === $request->user()->id, 404);
        Storage::disk('local')->delete($document->path);
        $document->delete();

        return back()->with('success', 'Document removed.');
    }
}
