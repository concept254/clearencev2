<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $t) {
            $t->string('tagline')->nullable();
            $t->text('legacy_hero_url')->nullable();
            $t->string('side_image')->nullable();
            $t->text('legacy_side_url')->nullable();
            $t->string('video_url')->nullable();
            $t->string('video_title')->nullable();
            $t->json('extras')->nullable(); // which extra sections to show: team, faqs, testimonials, downloads, cta
        });

        Schema::table('slides', function (Blueprint $t) {
            $t->string('subtitle')->nullable();
            $t->string('button2_label')->nullable();
            $t->string('button2_url')->nullable();
        });

        Schema::table('services', function (Blueprint $t) {
            $t->text('card_text')->nullable(); // short text for the home page cards
        });

        Schema::table('branches', function (Blueprint $t) {
            $t->string('map_query')->nullable(); // overrides the coordinates when set
        });

        Schema::table('users', function (Blueprint $t) {
            $t->string('avatar')->nullable();
            $t->text('about')->nullable();
            $t->string('profession')->nullable();
            $t->string('company')->nullable();
            $t->date('date_of_birth')->nullable();
            $t->string('nationality')->nullable();
            $t->string('id_number')->nullable();
            $t->string('maiden_name')->nullable();
            $t->string('alt_phone')->nullable();
            $t->string('address_line1')->nullable();
            $t->string('address_line2')->nullable();
            $t->string('city')->nullable();
            $t->string('province')->nullable();
            $t->string('postal_code')->nullable();
            $t->string('country')->nullable();
        });

        Schema::create('user_documents', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('label');
            $t->string('path'); // private disk
            $t->string('original_name');
            $t->string('mime')->nullable();
            $t->unsignedBigInteger('size')->default(0);
            $t->timestamps();
        });

        Schema::create('subscribers', function (Blueprint $t) {
            $t->id();
            $t->string('email')->unique();
            $t->string('name')->nullable();
            $t->string('source')->nullable();
            $t->timestamp('unsubscribed_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscribers');
        Schema::dropIfExists('user_documents');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['avatar', 'about', 'profession', 'company', 'date_of_birth', 'nationality', 'id_number', 'maiden_name', 'alt_phone', 'address_line1', 'address_line2', 'city', 'province', 'postal_code', 'country']));
        Schema::table('branches', fn (Blueprint $t) => $t->dropColumn('map_query'));
        Schema::table('services', fn (Blueprint $t) => $t->dropColumn('card_text'));
        Schema::table('slides', fn (Blueprint $t) => $t->dropColumn(['subtitle', 'button2_label', 'button2_url']));
        Schema::table('pages', fn (Blueprint $t) => $t->dropColumn(['tagline', 'legacy_hero_url', 'side_image', 'legacy_side_url', 'video_url', 'video_title', 'extras']));
    }
};
