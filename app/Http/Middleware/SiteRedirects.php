<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * 1. Applies the redirects table (old WordPress URLs -> new URLs).
 * 2. Keeps WordPress-style trailing slashes on public pages (/product/south-africa/).
 */
class SiteRedirects
{
    /** Paths that are application routes and must NOT get a trailing slash. */
    private array $excluded = [
        'admin', 'admin/*', 'portal', 'portal/*', 'apply', 'login', 'register', 'logout', 'forgot-password',
        'reset-password/*', 'documents/*', 'storage/*', 'build/*', 'up', 'wp-content/*', 'images/*',
        'sitemap.xml', 'robots.txt',
    ];

    public function handle(Request $request, Closure $next)
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return $next($request);
        }

        $path = $request->getPathInfo(); // always starts with "/"
        $key = rtrim($path, '/') ?: '/';

        $map = Cache::remember('redirects.map', 300, fn () => Redirect::where('is_active', true)->get()
            ->mapWithKeys(fn ($r) => [rtrim($r->from_path, '/') ?: '/' => [$r->to_path, $r->status_code]])->all());

        if (isset($map[$key])) {
            [$to, $code] = $map[$key];

            return redirect($to, $code);
        }

        $isFile = str_contains(basename($path), '.');
        if ($path !== '/' && ! str_ends_with($path, '/') && ! $isFile && ! $request->is(...$this->excluded)) {
            $qs = $request->getQueryString();

            return redirect($path . '/' . ($qs ? '?' . $qs : ''), 301);
        }

        return $next($request);
    }
}
