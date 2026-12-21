<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user();

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'avatar' => $user->avatar_url,
                    'is_admin' => $user->isAdmin(),
                    'is_super' => $user->isSuperAdmin(),
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'adminNav' => fn () => $user && $user->isAdmin() ? \App\Admin\Registry::nav($user->isSuperAdmin()) : [],
            'adminBadges' => fn () => $user && $user->isAdmin() ? ['new' => \App\Models\Application::where('status', 'received')->count()] : [],
            'site' => [
                'name' => Setting::get('site_name', 'Clearance Central'),
                'phone' => Setting::get('phone_primary'),
                'phone_link' => Setting::telLink(Setting::get('phone_primary')),
                'email' => Setting::get('email'),
                'whatsapp' => 'https://wa.me/' . preg_replace('/\D+/', '', (string) Setting::get('whatsapp_number')),
                'logo' => \App\Support\Media::url(Setting::get('logo')) ?: '/images/logo.webp',
            ],
        ]);
    }
}
