<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bulk_qr_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bulk_qr_id')->constrained('bulk_qrs')->cascadeOnDelete();
            $table->string('title');         // عنوان هر ردیف
            $table->text('url');            // لینک
            $table->string('qr_path')->nullable(); // مسیر فایل SVG در storage/public
            $table->enum('status', ['pending','success','failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index(['bulk_qr_id','status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bulk_qr_items');
    }
};
