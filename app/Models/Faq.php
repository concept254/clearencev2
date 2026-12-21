<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasSeo;

class Faq extends Model
{
    use HasSeo;
    protected $guarded = [];

    public function scopePublished($q) { return $q->where('status', 'published')->orderBy('sort_order'); }

}
