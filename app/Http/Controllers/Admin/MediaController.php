<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media as MediaModel;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class MediaController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Media', [
            'items' => MediaModel::latest()->paginate(30)->through(fn ($m) => [
                'id' => $m->id, 'name' => $m->original_name, 'url' => Media::url($m->path),
                'is_image' => str_starts_with((string) $m->mime, 'image/'), 'size' => round($m->size / 1024) . ' KB',
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate(['files' => 'required|array', 'files.*' => 'file|max:8192|mimes:jpg,jpeg,png,webp,gif,svg,pdf,doc,docx']);

        foreach ($request->file('files') as $file) {
            MediaModel::create([
                'path' => $file->store('media', 'public'), 'original_name' => $file->getClientOriginalName(),
                'mime' => $file->getClientMimeType(), 'size' => $file->getSize(),
            ]);
        }

        return back()->with('success', 'Uploaded.');
    }

    /** JSON endpoint used by the WYSIWYG editor to insert images. */
    public function upload(Request $request)
    {
        $request->validate(['file' => 'required|file|max:8192|mimes:jpg,jpeg,png,webp,gif,svg']);
        $file = $request->file('file');
        $item = MediaModel::create([
            'path' => $file->store('media', 'public'), 'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getClientMimeType(), 'size' => $file->getSize(),
        ]);

        return response()->json(['id' => $item->id, 'url' => Media::url($item->path), 'name' => $item->original_name]);
    }

    /** JSON list for the editor's image picker. */
    public function images()
    {
        return response()->json(MediaModel::where('mime', 'like', 'image/%')->latest()->limit(60)->get()->map(fn ($m) => [
            'id' => $m->id, 'url' => Media::url($m->path), 'name' => $m->original_name,
        ]));
    }

    public function destroy(MediaModel $media)
    {
        Storage::disk('public')->delete($media->path);
        $media->delete();

        return back()->with('success', 'Deleted.');
    }
}
