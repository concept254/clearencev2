<?php

namespace App\Http\Controllers;

use App\Models\ApplicationDocument;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /** Private files are only served to the owner or to staff. */
    public function show(ApplicationDocument $document)
    {
        $user = auth()->user();
        abort_unless($user->isAdmin() || $document->application->user_id === $user->id, 404);
        abort_unless(Storage::disk('local')->exists($document->path), 404);

        return Storage::disk('local')->response($document->path, $document->original_name);
    }
}
