<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    use HasImageUrl;
    protected $guarded = [];

    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('sort_order'); }

}
