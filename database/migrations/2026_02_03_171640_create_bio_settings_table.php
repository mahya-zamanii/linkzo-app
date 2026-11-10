<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bio_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('bio_profiles')->cascadeOnDelete();

            /* Templates */
            $table->string('template')->nullable();

            /* Style Override */
            $table->string('background_color')->nullable();
            $table->string('background_image')->nullable();

            $table->string('font_family')->nullable();
            $table->string('custom_font_path')->nullable();
            // اگر کاربر فونت آپلود کرد

            $table->string('text_color')->nullable();

            $table->string('button_color')->nullable();
            $table->string('button_text_color')->nullable();
            $table->string('button_radius')->nullable();

            /* SEO */
            $table->boolean('allow_index')->default(true);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            /* OpenGraph */
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();

            /* Private Bio */
            $table->string('page_password')->nullable();

            /* Content Blocks */
            $table->json('content_blocks')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bio_settings');
    }
};
