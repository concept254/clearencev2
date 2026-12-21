<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $t) {
            $t->id();
            $t->string('reference')->unique();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $t->string('status')->default('received')->index();
            $t->string('full_name');
            $t->string('email')->index();
            $t->string('phone')->nullable();
            $t->string('location')->nullable();  // country the applicant is applying from
            $t->string('subject')->nullable();
            $t->text('message')->nullable();
            $t->json('form_data')->nullable();   // wizard answers (maiden name, etc.)
            $t->string('courier_name')->nullable();
            $t->string('courier_tracking')->nullable();
            $t->timestamp('submitted_at')->nullable();
            $t->timestamp('completed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('application_documents', function (Blueprint $t) {
            $t->id();
            $t->foreignId('application_id')->constrained()->cascadeOnDelete();
            $t->foreignId('service_requirement_id')->nullable()->constrained()->nullOnDelete();
            $t->string('label');
            $t->string('path');                   // PRIVATE disk, never public
            $t->string('original_name');
            $t->string('mime')->nullable();
            $t->unsignedBigInteger('size')->default(0);
            $t->string('status')->default('pending'); // pending | approved | rejected
            $t->text('review_note')->nullable();
            $t->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('application_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('application_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('status')->nullable();
            $t->text('note')->nullable();
            $t->boolean('is_public')->default(true); // visible to the applicant
            $t->timestamps();
        });

        Schema::create('application_messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('application_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->text('body');
            $t->boolean('is_internal')->default(false); // staff-only note
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['application_messages', 'application_events', 'application_documents', 'applications'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
