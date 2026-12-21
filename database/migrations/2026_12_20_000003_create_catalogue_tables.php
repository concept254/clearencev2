<?php

use App\Support\SeoColumns;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $t) {
            $t->id();
            $t->char('iso2', 2)->unique(); // drives the SVG flag (flag-icons)
            $t->string('name');
            $t->string('slug')->unique();
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('service_types', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('icon')->nullable(); // lucide icon name
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wp_id')->nullable()->unique();
            $t->foreignId('country_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('service_type_id')->nullable()->constrained()->nullOnDelete();
            $t->string('slug')->unique(); // served at /product/{slug}/ (kept from WooCommerce for SEO)
            $t->string('title');
            $t->text('short_description')->nullable();
            $t->longText('description')->nullable();
            $t->decimal('price', 10, 2)->nullable();
            $t->string('currency', 3)->default('ZAR');
            $t->string('price_note')->nullable();   // e.g. "Request a quote"
            $t->string('turnaround')->nullable();
            $t->string('image')->nullable();        // local storage path
            $t->text('legacy_image_url')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->string('status')->default('published')->index();
            $t->unsignedInteger('sort_order')->default(0);
            SeoColumns::add($t);
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('service_requirements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('service_id')->constrained()->cascadeOnDelete();
            $t->string('label');
            $t->text('help')->nullable();
            $t->boolean('is_required')->default(true);
            $t->string('accepts')->default('pdf,jpg,jpeg,png');
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['service_requirements', 'services', 'service_types', 'countries'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
