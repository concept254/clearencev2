<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasSeo;

class Branch extends Model
{
    use HasSeo;

    /** Embeddable Google map (no API key needed). */
    public function getMapUrlAttribute(): string
    {
        if ($this->map_query) {
            return 'https://maps.google.com/maps?q=' . urlencode($this->map_query) . '&z=16&output=embed';
        }
        if ($this->latitude && $this->longitude) {
            return 'https://maps.google.com/maps?q=' . $this->latitude . ',' . $this->longitude . '&z=13&output=embed';
        }

        return 'https://maps.google.com/maps?q=' . urlencode(trim($this->physical_address . ' ' . $this->name)) . '&z=12&output=embed';
    }

    public function getDirectionsUrlAttribute(): string
    {
        $q = $this->map_query ?: (($this->latitude && $this->longitude) ? $this->latitude . ',' . $this->longitude : trim($this->physical_address . ' ' . $this->name));

        return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($q);
    }
    protected $guarded = [];

    public function scopePublished($q) { return $q->where('status', 'published')->orderBy('sort_order'); }

}
