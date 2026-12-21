<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;

class SeoColumns
{
    public static function add(Blueprint $t): void
    {
        $t->string('seo_title')->nullable();
        $t->text('seo_description')->nullable();
        $t->string('seo_focus_keyword')->nullable();
        $t->string('seo_canonical')->nullable();
        $t->string('seo_og_image')->nullable();
        $t->boolean('seo_noindex')->default(false);
    }
}
