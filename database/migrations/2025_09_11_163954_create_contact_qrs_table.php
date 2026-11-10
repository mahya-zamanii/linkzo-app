<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('contact_qrs', function (Blueprint $table) {
            $table->id();
            $table->string('title');              // عنوان
            $table->string('first_name');         // نام
            $table->string('last_name');          // نام خانوادگی
            $table->string('phone', 50);          // شماره
            $table->string('website')->nullable();// سایت (اختیاری)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_qrs');
    }
};
