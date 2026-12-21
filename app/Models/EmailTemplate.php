<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    protected $guarded = [];

    /** @return array{0:string,1:string}|null [subject, html body] with {placeholders} filled in */
    public static function render(string $key, array $vars): ?array
    {
        $t = static::where('key', $key)->where('is_active', true)->first();
        if (! $t) {
            return null;
        }
        $raw = [];
        $html = [];
        foreach ($vars as $k => $v) {
            $raw['{' . $k . '}'] = (string) $v;
            $html['{' . $k . '}'] = e((string) $v);
        }

        return [strtr($t->subject, $raw), strtr($t->body, $html)];
    }

}
