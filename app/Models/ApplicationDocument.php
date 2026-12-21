<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationDocument extends Model
{
    protected $guarded = [];

    public function application() { return $this->belongsTo(Application::class); }
    public function requirement() { return $this->belongsTo(ServiceRequirement::class, 'service_requirement_id'); }

}
