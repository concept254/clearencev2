<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class Media
{
    /** Public URL for an uploaded file, or the (re-mapped) legacy WordPress URL. */
    public static function url(?string $path, ?string $legacy = null): ?string
    {
        if ($path) {
            return Storage::disk('public')->url($path);
        }

        return self::legacy($legacy);
    }

    /**
     * Old images live at https://clearancecentral.co.za/wp-content/uploads/... If the old uploads folder has been
     * copied to public/wp-content/uploads, serve them from this site (same path, so image URLs keep their SEO).
     */
    public static function legacy(?string $url): ?string
    {
        if (! $url) {
            return null;
        }
        $path = parse_url($url, PHP_URL_PATH);
        if ($path && str_starts_with($path, '/wp-content/uploads/') && file_exists(public_path($path))) {
            return $path;
        }

        return $url;
    }

    /** Re-points absolute old-site image links inside stored HTML once the uploads folder is local. */
    public static function html(?string $html): string
    {
        if (! $html) {
            return '';
        }
        if (is_dir(public_path('wp-content/uploads'))) {
            $html = str_replace(
                ['https://clearancecentral.co.za/wp-content/', 'http://clearancecentral.co.za/wp-content/', 'https://www.clearancecentral.co.za/wp-content/'],
                '/wp-content/',
                $html
            );
        }

        return $html;
    }
}
