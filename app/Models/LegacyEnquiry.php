<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegacyEnquiry extends Model
{
    protected $casts = ['received_at' => 'datetime'];
    protected $guarded = [];

}
