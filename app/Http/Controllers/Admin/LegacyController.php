<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegacyEnquiry;
use App\Models\LegacyOrder;
use Illuminate\Http\Request;
use Inertia\Inertia;

/** Read-only archive of the old WordPress enquiries and WooCommerce orders. */
class LegacyController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab') === 'orders' ? 'orders' : 'enquiries';
        $term = trim((string) $request->query('search'));

        if ($tab === 'orders') {
            $q = LegacyOrder::query()->orderByDesc('placed_at');
            if ($term) {
                $q->where(fn ($w) => $w->where('email', 'like', "%{$term}%")->orWhere('first_name', 'like', "%{$term}%")->orWhere('last_name', 'like', "%{$term}%"));
            }
            $rows = $q->paginate(25)->withQueryString()->through(fn ($o) => [
                'id' => $o->id, 'wp_id' => $o->wp_id, 'name' => trim($o->first_name . ' ' . $o->last_name), 'email' => $o->email, 'phone' => $o->phone,
                'status' => $o->status, 'total' => $o->currency . ' ' . number_format((float) $o->total, 2),
                'placed_at' => $o->placed_at?->format('j M Y'), 'paid_at' => $o->paid_at?->format('j M Y'),
            ]);
        } else {
            $q = LegacyEnquiry::query()->orderByDesc('received_at');
            if ($term) {
                $q->where(fn ($w) => $w->where('email', 'like', "%{$term}%")->orWhere('name', 'like', "%{$term}%")
                    ->orWhere('subject', 'like', "%{$term}%")->orWhere('message', 'like', "%{$term}%"));
            }
            $rows = $q->paginate(25)->withQueryString()->through(fn ($e) => [
                'id' => $e->id, 'name' => $e->name, 'email' => $e->email, 'location' => $e->location, 'subject' => $e->subject,
                'message' => $e->message, 'received_at' => $e->received_at?->format('j M Y, H:i'),
            ]);
        }

        return Inertia::render('Admin/Legacy', [
            'tab' => $tab, 'rows' => $rows, 'filters' => ['search' => $term],
            'counts' => ['enquiries' => LegacyEnquiry::count(), 'orders' => LegacyOrder::count()],
        ]);
    }
}
