<?php

use App\Support\SeoColumns;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('group')->default('general')->index();
            $t->string('key')->unique();
            $t->longText('value')->nullable();
            $t->string('type')->default('text'); // text | textarea | url | image | email | phone
            $t->string('label')->nullable();
            $t->timestamps();
        });

        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wp_id')->nullable()->unique();
            $t->foreignId('parent_id')->nullable()->constrained('pages')->nullOnDelete();
            $t->string('path')->unique();            // e.g. "about-us/meet-the-team" (no slashes at ends)
            $t->string('title');
            $t->string('template')->default('default'); // default|home|contact|faqs|services|testimonials|downloads|thank-you
            $t->longText('content')->nullable();       // HTML, edited in admin
            $t->json('blocks')->nullable();            // future block builder
            $t->string('hero_image')->nullable();
            $t->string('status')->default('published')->index();
            $t->unsignedInteger('sort_order')->default(0);
            SeoColumns::add($t);
            $t->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $t) {
            $t->id();
            $t->string('menu')->index(); // header | footer_pcc | footer_about | footer_sa | footer_legal
            $t->foreignId('parent_id')->nullable()->constrained('menu_items')->nullOnDelete();
            $t->string('label');
            $t->string('url');
            $t->boolean('new_tab')->default(false);
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('redirects', function (Blueprint $t) {
            $t->id();
            $t->string('from_path')->unique();
            $t->string('to_path');
            $t->unsignedSmallInteger('status_code')->default(301);
            $t->unsignedInteger('hits')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('media', function (Blueprint $t) {
            $t->id();
            $t->string('disk')->default('public');
            $t->string('path');
            $t->string('original_name');
            $t->string('mime')->nullable();
            $t->unsignedBigInteger('size')->default(0);
            $t->string('alt')->nullable();
            $t->timestamps();
        });

        Schema::create('email_templates', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique(); // admin_new_application | applicant_received | status_changed ...
            $t->string('subject');
            $t->longText('body');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['email_templates', 'media', 'redirects', 'menu_items', 'pages', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
