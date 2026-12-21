<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasSeo;

    protected $guarded = [];

    protected $casts = ['extras' => 'array', 'blocks' => 'array'];

    public function parent() { return $this->belongsTo(self::class, 'parent_id'); }
    public function children() { return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order'); }
    public function scopePublished($q) { return $q->where('status', 'published'); }

    public function getHeroUrlAttribute(): ?string { return Media::url($this->hero_image, $this->legacy_hero_url); }
    public function getSideUrlAttribute(): ?string { return Media::url($this->side_image, $this->legacy_side_url); }

    public function hasExtra(string $key): bool
    {
        return in_array($key, $this->extras ?? [], true);
    }
}
