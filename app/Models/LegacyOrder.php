<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegacyOrder extends Model
{
    protected $casts = ['placed_at' => 'datetime', 'paid_at' => 'datetime'];
    protected $guarded = [];

}
