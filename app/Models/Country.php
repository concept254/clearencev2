<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $guarded = [];

    public function services() { return $this->hasMany(Service::class); }
    /** CSS class for the flag-icons package, e.g. fi fi-za */
    public function flagClass(): string { return 'fi fi-' . strtolower($this->iso2); }

}
