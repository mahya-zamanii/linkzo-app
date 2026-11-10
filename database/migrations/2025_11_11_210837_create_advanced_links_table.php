<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('advanced_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('original_url', 2048);
            $table->string('short_code', 64)->unique();
            $table->string('description', 255)->nullable();

            // امنیت
            $table->boolean('is_protected')->default(false);
            $table->string('password_hash')->nullable();
            $table->unsignedSmallInteger('max_attempts')->default(3);
            $table->unsignedSmallInteger('failed_attempts')->default(0);
            $table->timestamp('lock_until')->nullable();

            // وضعیت
            $table->boolean('is_active')->default(true);

            // انقضا
            $table->timestamp('expire_at')->nullable();
            $table->string('expire_mode', 16)->nullable(); // date | duration (اختیاری)
            $table->unsignedInteger('expire_days')->nullable();
            $table->unsignedInteger('expire_hours')->nullable();
            $table->unsignedInteger('expire_minutes')->nullable();

            // آمار
            $table->unsignedBigInteger('visits_count')->default(0);
            $table->timestamp('last_accessed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'is_active']);
            $table->index('expire_at');
        });
    }

    public function down(): void {
        Schema::dropIfExists('advanced_links');
    }
};
