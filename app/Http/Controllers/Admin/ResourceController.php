<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Registry;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

/** One generic CRUD controller driven by App\Admin\Registry. */
class ResourceController extends Controller
{
    private function cfg(string $resource): array
    {
        $cfg = Registry::get($resource);
        abort_if(! empty($cfg['super']) && ! auth()->user()->isSuperAdmin(), 403);

        return $cfg;
    }

    public function index(Request $request, string $resource)
    {
        $cfg = $this->cfg($resource);
        $q = $cfg['model']::query()->with($cfg['with'] ?? []);

        if ($term = trim((string) $request->query('search'))) {
            $q->where(function ($w) use ($cfg, $term) {
                foreach ($cfg['search'] as $col) {
                    $w->orWhere($col, 'like', "%{$term}%");
                }
            });
        }
        [$col, $dir] = $cfg['order'] ?? ['id', 'desc'];
        $rows = $q->orderBy($col, $dir)->paginate(20)->withQueryString()->through(function ($m) use ($cfg) {
            return [
                'id' => $m->id,
                'cells' => collect($cfg['columns'])->map(fn ($c) => data_get($m, $c['key']))->all(),
            ];
        });

        return Inertia::render('Admin/Resource/Index', [
            'resource' => $this->meta($cfg),
            'rows' => $rows,
            'filters' => ['search' => $term],
        ]);
    }

    public function create(string $resource)
    {
        $cfg = $this->cfg($resource);
        abort_if(! empty($cfg['no_create']), 403);

        return $this->form($cfg, null);
    }

    public function edit(string $resource, int $id)
    {
        $cfg = $this->cfg($resource);

        return $this->form($cfg, $cfg['model']::findOrFail($id));
    }

    public function store(Request $request, string $resource)
    {
        $cfg = $this->cfg($resource);
        abort_if(! empty($cfg['no_create']), 403);
        $this->save($request, $cfg, new $cfg['model']());

        return redirect("/admin/{$resource}")->with('success', $cfg['singular'] . ' created.');
    }

    public function update(Request $request, string $resource, int $id)
    {
        $cfg = $this->cfg($resource);
        $this->save($request, $cfg, $cfg['model']::findOrFail($id));

        return redirect("/admin/{$resource}")->with('success', $cfg['singular'] . ' saved.');
    }

    public function destroy(string $resource, int $id)
    {
        $cfg = $this->cfg($resource);
        abort_if(! empty($cfg['no_delete']), 403);
        $model = $cfg['model']::findOrFail($id);
        abort_if($resource === 'users' && $model->id === auth()->id(), 403, 'You cannot delete your own account.');
        $model->delete();

        return redirect("/admin/{$resource}")->with('success', $cfg['singular'] . ' deleted.');
    }

    // ---------------------------------------------------------------------------------------------------------

    private function meta(array $cfg): array
    {
        return [
            'slug' => $cfg['slug'], 'label' => $cfg['label'], 'singular' => $cfg['singular'], 'columns' => $cfg['columns'],
            'no_create' => ! empty($cfg['no_create']), 'no_delete' => ! empty($cfg['no_delete']),
        ];
    }

    private function form(array $cfg, ?Model $model)
    {
        $fields = collect($cfg['fields'])->map(function ($f) {
            if (isset($f['options_from'])) {
                [$cls, $v, $l] = $f['options_from'];
                $f['options'] = $cls::orderBy($l)->get()->map(fn ($m) => ['value' => $m->{$v}, 'label' => $m->{$l}])->all();
            }
            unset($f['rules'], $f['options_from']);

            return $f;
        })->values();

        $values = [];
        $current = [];
        foreach ($cfg['fields'] as $f) {
            $k = $f['key'];
            $default = $f['default'] ?? ($f['type'] === 'boolean' ? false : '');
            if ($f['type'] === 'password') {
                $values[$k] = '';
            } elseif (in_array($f['type'], ['image', 'file'], true)) {
                $values[$k] = null;
                $legacy = ['image' => 'legacy_image_url', 'hero_image' => 'legacy_hero_url', 'side_image' => 'legacy_side_url', 'file_path' => 'legacy_file_url'][$k] ?? null;
                if ($model && $model->{$k}) {
                    $current[$k] = Media::url($model->{$k});
                } elseif ($model && $legacy && $model->{$legacy}) {
                    $current[$k] = Media::legacy($model->{$legacy});
                }
            } elseif ($f['type'] === 'checkboxes') {
                $values[$k] = $model ? (array) ($model->{$k} ?? []) : [];
            } elseif ($f['type'] === 'boolean') {
                $values[$k] = $model ? (bool) $model->{$k} : (bool) $default;
            } else {
                $values[$k] = $model ? ($model->{$k} ?? '') : $default;
            }
        }

        return Inertia::render('Admin/Resource/Form', [
            'resource' => $this->meta($cfg),
            'fields' => $fields,
            'values' => $values,
            'current' => (object) $current,
            'id' => $model?->id,
            'requirements' => ! empty($cfg['requirements']) && $model
                ? $model->requirements->map(fn ($r) => ['id' => $r->id, 'label' => $r->label, 'help' => $r->help, 'is_required' => (bool) $r->is_required])->values()
                : [],
            'has_requirements' => ! empty($cfg['requirements']),
        ]);
    }

    private function save(Request $request, array $cfg, Model $model): void
    {
        $table = $model->getTable();
        $rules = [];
        foreach ($cfg['fields'] as $f) {
            if ($f['type'] === 'boolean') {
                continue;
            }
            if ($f['type'] === 'checkboxes') {
                $rules[$f['key']] = 'nullable|array';
                continue;
            }
            $parts = explode('|', $f['rules'] ?? 'nullable');
            if (! empty($f['unique'])) {
                $parts[] = Rule::unique($table, $f['key'])->ignore($model->id);
            }
            $rules[$f['key']] = $parts;
        }
        if (! empty($cfg['requirements'])) {
            $rules['requirements'] = 'nullable|array';
            $rules['requirements.*.label'] = 'required|string|max:255';
            $rules['requirements.*.help'] = 'nullable|string|max:500';
        }
        $request->validate($rules);

        $data = [];
        foreach ($cfg['fields'] as $f) {
            $k = $f['key'];
            switch ($f['type']) {
                case 'boolean':
                    $data[$k] = $request->boolean($k);
                    break;
                case 'checkboxes':
                    $data[$k] = array_values((array) $request->input($k, []));
                    break;
                case 'image':
                case 'file':
                    if ($request->hasFile($k)) {
                        $data[$k] = $request->file($k)->store('uploads/' . $cfg['slug'], 'public');
                    }
                    break;
                case 'password':
                    if (filled($request->input($k))) {
                        $data[$k] = $request->input($k);
                    }
                    break;
                default:
                    $v = $request->input($k);
                    if ($v === '' || $v === null) {
                        $v = array_key_exists('default', $f) && in_array($f['type'], ['number', 'select'], true) && empty($f['nullable']) ? $f['default'] : null;
                    }
                    $data[$k] = $v;
            }
        }

        // auto slug
        foreach ($cfg['fields'] as $f) {
            if (isset($f['slug_from']) && empty($data[$f['key']])) {
                $base = Str::slug((string) $request->input($f['slug_from'])) ?: 'item';
                $slug = $base;
                $n = 2;
                while ($model::query()->where($f['key'], $slug)->where('id', '!=', $model->id ?? 0)->exists()) {
                    $slug = $base . '-' . $n++;
                }
                $data[$f['key']] = $slug;
            }
        }
        if ($cfg['slug'] === 'pages') {
            $data['path'] = trim((string) $data['path'], '/');
            $parent = str_contains($data['path'], '/') ? Page::where('path', substr($data['path'], 0, strrpos($data['path'], '/')))->value('id') : null;
            $data['parent_id'] = $parent;
        }
        if ($cfg['slug'] === 'redirects') {
            $data['from_path'] = '/' . ltrim((string) $data['from_path'], '/');
        }
        if ($cfg['slug'] === 'users' && $model->exists && $model->id === auth()->id()) {
            $data['role'] = $model->role;      // you cannot demote or lock yourself out
            $data['is_active'] = true;
        }

        $model->forceFill($data)->save();

        if (! empty($cfg['requirements'])) {
            $this->syncRequirements($model, (array) $request->input('requirements', []));
        }
    }

    private function syncRequirements(Model $service, array $items): void
    {
        $keep = [];
        foreach (array_values($items) as $i => $r) {
            $attrs = [
                'label' => $r['label'], 'help' => $r['help'] ?? null, 'is_required' => ! empty($r['is_required']), 'sort_order' => $i,
            ];
            $existing = ! empty($r['id']) ? $service->requirements()->find($r['id']) : null;
            if ($existing) {
                $existing->update($attrs);
                $keep[] = $existing->id;
            } else {
                $keep[] = $service->requirements()->create($attrs)->id;
            }
        }
        $service->requirements()->whereNotIn('id', $keep)->delete();
    }
}
