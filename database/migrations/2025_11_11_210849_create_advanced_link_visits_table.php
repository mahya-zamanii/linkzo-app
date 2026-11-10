<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('advanced_link_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('advanced_link_id')->constrained()->cascadeOnDelete();

            $table->string('ip', 45)->nullable();
            $table->string('country', 64)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('referrer', 2048)->nullable();

            $table->boolean('is_success')->default(false); // بعد از عبور از رمز
            $table->timestamps();

            $table->index(['advanced_link_id', 'is_success']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('advanced_link_visits');
    }
};
