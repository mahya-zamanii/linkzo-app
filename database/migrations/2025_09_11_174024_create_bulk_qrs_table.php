<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bulk_qrs', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // عنوان دسته
            $table->string('file_path'); // مسیر فایل آپلودی (اختیاری برای نگهداری)
            $table->unsignedInteger('total')->default(0);
            $table->unsignedInteger('processed')->default(0);
            $table->enum('status', ['pending','processing','done','failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bulk_qrs');
    }
};
