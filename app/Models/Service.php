<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\HasSeo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasImageUrl, HasSeo, SoftDeletes;
    protected $guarded = [];

    public function country() { return $this->belongsTo(Country::class); }
    public function type() { return $this->belongsTo(ServiceType::class, 'service_type_id'); }
    public function requirements() { return $this->hasMany(ServiceRequirement::class)->orderBy('sort_order'); }
    public function applications() { return $this->hasMany(Application::class); }
    public function scopePublished($q) { return $q->where('status', 'published'); }

}
