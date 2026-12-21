<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Read-only archive of the old WordPress/Flamingo enquiries (2018 - 2026).
        Schema::create('legacy_enquiries', function (Blueprint $t) {
            $t->id();
            $t->string('name')->nullable();
            $t->string('email')->nullable()->index();
            $t->string('location')->nullable();
            $t->string('subject')->nullable();
            $t->text('message')->nullable();
            $t->timestamp('received_at')->nullable()->index();
            $t->timestamps();
        });

        // Read-only archive of the old WooCommerce (PayFast) orders.
        Schema::create('legacy_orders', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wp_id')->unique();
            $t->string('status')->index();
            $t->string('first_name')->nullable();
            $t->string('last_name')->nullable();
            $t->string('email')->nullable()->index();
            $t->string('phone')->nullable();
            $t->string('address')->nullable();
            $t->string('payment_method')->nullable();
            $t->string('currency', 3)->default('ZAR');
            $t->decimal('total', 10, 2)->default(0);
            $t->timestamp('placed_at')->nullable();
            $t->timestamp('paid_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legacy_orders');
        Schema::dropIfExists('legacy_enquiries');
    }
};
