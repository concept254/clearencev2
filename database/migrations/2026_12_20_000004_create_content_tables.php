<?php

use App\Support\SeoColumns;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wp_id')->nullable()->unique();
            $t->string('slug')->unique();           // /faq/{slug}/
            $t->string('question');
            $t->longText('answer')->nullable();
            $t->string('status')->default('published');
            $t->unsignedInteger('sort_order')->default(0);
            SeoColumns::add($t);
            $t->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wp_id')->nullable()->unique();
            $t->string('slug')->unique();           // /testimonial/{slug}/
            $t->string('name');
            $t->string('position')->nullable();     // e.g. "UK (SA police clearance)"
            $t->char('country_code', 2)->nullable();
            $t->text('message');
            $t->string('image')->nullable();
            $t->text('legacy_image_url')->nullable();
            $t->string('status')->default('published');
            $t->unsignedInteger('sort_order')->default(0);
            SeoColumns::add($t);
            $t->timestamps();
        });

        Schema::create('branches', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wp_id')->nullable()->unique();
            $t->string('slug')->unique();           // /store/{slug}/
            $t->string('name');
            $t->char('country_code', 2)->nullable();
            $t->string('regional_manager')->nullable();
            $t->string('email')->nullable();
            $t->string('phone')->nullable();
            $t->string('fax')->nullable();
            $t->text('physical_address')->nullable();
            $t->text('postal_address')->nullable();
            $t->string('province')->nullable();
            $t->decimal('latitude', 10, 7)->nullable();
            $t->decimal('longitude', 10, 7)->nullable();
            $t->string('status')->default('published');
            $t->unsignedInteger('sort_order')->default(0);
            SeoColumns::add($t);
            $t->timestamps();
        });

        Schema::create('team_members', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wp_id')->nullable()->unique();
            $t->string('slug')->unique();           // /staff/{slug}/
            $t->string('name');
            $t->string('position')->nullable();
            $t->text('intro')->nullable();
            $t->string('image')->nullable();
            $t->text('legacy_image_url')->nullable();
            $t->string('status')->default('published');
            $t->unsignedInteger('sort_order')->default(0);
            SeoColumns::add($t);
            $t->timestamps();
        });

        Schema::create('downloads', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wp_id')->nullable()->unique();
            $t->string('slug')->unique();           // /download/{slug}/ (old slugs kept)
            $t->string('title');
            $t->text('intro')->nullable();
            $t->string('file_path')->nullable();
            $t->text('legacy_file_url')->nullable();
            $t->string('status')->default('published');
            $t->unsignedInteger('sort_order')->default(0);
            SeoColumns::add($t);
            $t->timestamps();
        });

        Schema::create('slides', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wp_id')->nullable()->unique();
            $t->string('title');
            $t->text('intro')->nullable();
            $t->string('button_label')->nullable();
            $t->string('button_url')->nullable();
            $t->string('image')->nullable();
            $t->text('legacy_image_url')->nullable();
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['slides', 'downloads', 'team_members', 'branches', 'testimonials', 'faqs'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
