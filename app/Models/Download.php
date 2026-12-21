<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasSeo;
use App\Support\Media;

class Download extends Model
{
    use HasSeo;

    public function getFileUrlAttribute(): ?string
    {
        return Media::url($this->file_path, $this->legacy_file_url);
    }
    protected $guarded = [];

    public function scopePublished($q) { return $q->where('status', 'published')->orderBy('sort_order'); }

}
