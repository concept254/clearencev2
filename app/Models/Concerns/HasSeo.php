<?php

namespace App\Models\Concerns;

use App\Models\Setting;
use App\Support\Media;

trait HasSeo
{
    /** Resolved SEO values for the layout; falls back to the given defaults. */
    public function seo(?string $fallbackTitle = null, ?string $fallbackDescription = null, bool $suffix = true): array
    {
        $base = $fallbackTitle ?? $this->title ?? $this->name ?? $this->question ?? '';

        return [
            'title' => $this->seo_title ?: ($base . ($suffix ? Setting::get('default_title_suffix', '') : '')),
            'description' => $this->seo_description ?: $fallbackDescription,
            'canonical' => $this->seo_canonical ?: null,
            'og_image' => $this->seo_og_image ? Media::url($this->seo_og_image) : null,
            'noindex' => (bool) $this->seo_noindex,
        ];
    }
}
