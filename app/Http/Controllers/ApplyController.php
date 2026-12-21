<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Service;
use App\Models\User;
use App\Http\Controllers\Portal\PortalController;
use Illuminate\Support\Facades\Storage;
use App\Services\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class ApplyController extends Controller
{
    public function create(Request $request)
    {
        $services = Service::published()->with(['country', 'type', 'requirements'])->orderBy('sort_order')->get()->map(fn ($s) => [
            'id' => $s->id,
            'slug' => $s->slug,
            'title' => $s->title,
            'iso' => $s->country?->iso2,
            'country' => $s->country?->name,
            'type' => $s->type?->name,
            'requirements' => $s->requirements->map(fn ($r) => [
                'id' => $r->id, 'label' => $r->label, 'help' => $r->help, 'required' => (bool) $r->is_required,
            ])->values(),
        ]);

        $u = $request->user();

        return Inertia::render('Apply', [
            'services' => $services,
            'selected' => $request->query('service'),
            'prefill' => $u ? [
                'full_name' => $u->name, 'email' => $u->email, 'phone' => $u->phone, 'address_line1' => $u->address_line1,
                'city' => $u->city, 'postal_code' => $u->postal_code, 'country' => $u->country, 'profession' => $u->profession,
                'maiden_name' => $u->maiden_name, 'id_number' => $u->id_number, 'nationality' => $u->nationality,
            ] : null,
            'saved' => $u ? $u->documents()->latest()->get()->map(fn ($d) => ['id' => $d->id, 'label' => $d->label, 'name' => $d->original_name]) : [],
        ]);
    }

    public function store(Request $request, Notifier $notifier)
    {
        $guest = ! Auth::check();
        $file = 'nullable|file|max:8192|mimes:pdf,jpg,jpeg,png,webp';

        $rules = [
            'service_id' => 'required|exists:services,id',
            'full_name' => 'required|string|max:120',
            'email' => ['required', 'email', 'max:190'],
            'phone' => 'required|string|max:40',
            'location' => 'required|string|max:100',
            'message' => 'nullable|string|max:3000',
            'address_line1' => 'nullable|string|max:190',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'profession' => 'nullable|string|max:120',
            'maiden_name' => 'nullable|string|max:120',
            'id_number' => 'nullable|string|max:60',
            'nationality' => 'nullable|string|max:80',
            'save_profile' => 'boolean',
            'saved_documents' => 'nullable|array',
            'saved_documents.*' => 'nullable|integer',
            'documents' => 'nullable|array',
            'documents.*' => $file,
            'extra_documents' => 'nullable|array|max:10',
            'extra_documents.*' => $file,
        ];
        if ($guest) {
            $rules['email'][] = Rule::unique('users', 'email');
            $rules['password'] = 'required|string|min:8|confirmed';
            $rules['terms'] = 'accepted';
        }

        $data = $request->validate($rules, [
            'email.unique' => 'An account with this email already exists. Please sign in first.',
            'terms.accepted' => 'Please accept the terms to continue.',
        ]);

        $user = $request->user();
        if ($guest) {
            $user = User::create([
                'name' => $data['full_name'], 'email' => $data['email'], 'phone' => $data['phone'],
                'password' => $data['password'], 'role' => 'applicant',
            ]);
            Auth::login($user);
            $request->session()->regenerate();
        } elseif (! $user->phone) {
            $user->update(['phone' => $data['phone']]);
        }

        $service = Service::with('requirements')->findOrFail($data['service_id']);

        $application = Application::create([
            'user_id' => $user->id,
            'service_id' => $service->id,
            'full_name' => $data['full_name'],
            'email' => $user->email,
            'phone' => $data['phone'],
            'location' => $data['location'],
            'subject' => $service->title,
            'message' => $data['message'] ?? null,
            'form_data' => ['source' => 'apply-wizard'] + collect($data)->only(['address_line1', 'city', 'postal_code', 'profession', 'maiden_name', 'id_number', 'nationality'])->filter()->all(),
        ]);

        // Re-use the personal details next time (always for a brand new account, when ticked for existing ones).
        if ($guest || $request->boolean('save_profile')) {
            foreach (['address_line1', 'city', 'postal_code', 'profession', 'maiden_name', 'id_number', 'nationality'] as $f) {
                if (! empty($data[$f])) {
                    $user->{$f} = $data[$f];
                }
            }
            if (! $user->country && ! empty($data['location'])) {
                $user->country = $data['location'];
            }
            $user->save();
        }

        // Documents tied to a requirement
        foreach ($request->file('documents', []) as $requirementId => $upload) {
            $req = $service->requirements->firstWhere('id', (int) $requirementId);
            $this->storeDocument($application, $upload, $req?->label ?? 'Document', $req?->id, $user->id);
        }
        // Anything else
        foreach ($request->file('extra_documents', []) as $upload) {
            $this->storeDocument($application, $upload, 'Supporting document', null, $user->id);
        }

        // Documents picked from the user's saved profile documents
        foreach ((array) $request->input('saved_documents', []) as $requirementId => $savedId) {
            $saved = $savedId ? $user->documents()->find((int) $savedId) : null;
            if (! $saved || ! Storage::disk('local')->exists($saved->path)) {
                continue;
            }
            $req = $service->requirements->firstWhere('id', (int) $requirementId);
            $target = "applications/{$application->reference}/" . basename($saved->path);
            Storage::disk('local')->copy($saved->path, $target);
            $application->documents()->create([
                'service_requirement_id' => $req?->id, 'label' => $req?->label ?? $saved->label, 'path' => $target,
                'original_name' => $saved->original_name, 'mime' => $saved->mime, 'size' => $saved->size, 'uploaded_by' => $user->id,
            ]);
        }

        $notifier->applicationReceived($application);

        return redirect('/portal/applications/' . $application->id)
            ->with('success', "Application {$application->reference} submitted. We'll keep you updated here and by email.");
    }

    public static function storeDocument(Application $application, $upload, string $label, ?int $requirementId, ?int $userId): ApplicationDocument
    {
        return $application->documents()->create([
            'service_requirement_id' => $requirementId,
            'label' => $label,
            'path' => $upload->store("applications/{$application->reference}", 'local'),
            'original_name' => $upload->getClientOriginalName(),
            'mime' => $upload->getClientMimeType(),
            'size' => $upload->getSize(),
            'uploaded_by' => $userId,
        ]);
    }
}
