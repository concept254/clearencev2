<?php

namespace App\Models\Concerns;

use App\Support\Media;

trait HasImageUrl
{
    public function getImageUrlAttribute(): ?string
    {
        return Media::url($this->image ?? null, $this->legacy_image_url ?? null);
    }
}
