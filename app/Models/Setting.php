<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $guarded = [];

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = Cache::rememberForever('settings.all', fn () => static::pluck('value', 'key')->all());

        return $all[$key] ?? $default;
    }

    public static function put(string $key, mixed $value, string $group = 'general', string $type = 'text', ?string $label = null): void
    {
        static::updateOrCreate(['key' => $key], compact('value', 'group', 'type', 'label'));
        Cache::forget('settings.all');
    }

    /** Digits-only phone for tel: and wa.me links, e.g. +27 63 179 2418 => +27631792418 */
    public static function telLink(?string $phone): string
    {
        return 'tel:+' . ltrim(preg_replace('/\D+/', '', (string) $phone), '+');
    }

}
