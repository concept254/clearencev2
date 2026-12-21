<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $guarded = [];

    public function children() { return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order'); }
    public function scopeMenu($q, string $menu) { return $q->where('menu', $menu)->where('is_active', true)->whereNull('parent_id')->orderBy('sort_order'); }

}
