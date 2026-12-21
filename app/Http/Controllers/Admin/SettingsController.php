<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;

class SettingsController extends Controller
{
    private array $groupNames = [
        'general' => 'General', 'contact' => 'Contact details', 'home' => 'Home page', 'social' => 'Social media', 'seo' => 'SEO & tracking',
    ];

    public function index()
    {
        $groups = Setting::orderBy('id')->get()->groupBy('group')->map(fn ($items, $g) => [
            'name' => $this->groupNames[$g] ?? ucfirst($g),
            'items' => $items->map(fn ($s) => [
                'key' => $s->key, 'label' => $s->label ?: $s->key, 'type' => $s->type, 'value' => $s->type === 'image' ? null : $s->value,
                'current' => $s->type === 'image' && $s->value ? Media::url($s->value) : null,
            ])->values(),
        ])->values();

        return Inertia::render('Admin/Settings', ['groups' => $groups]);
    }

    public function update(Request $request)
    {
        $request->validate(['settings' => 'nullable|array', 'settings.*' => 'nullable|string|max:5000', 'files.*' => 'nullable|image|max:4096']);

        foreach ((array) $request->input('settings', []) as $key => $value) {
            Setting::where('key', $key)->where('type', '!=', 'image')->update(['value' => $value]);
        }
        foreach ((array) $request->file('files', []) as $key => $file) {
            Setting::where('key', $key)->update(['value' => $file->store('uploads/settings', 'public')]);
        }
        Cache::forget('settings.all');

        return back()->with('success', 'Settings saved.');
    }
}
