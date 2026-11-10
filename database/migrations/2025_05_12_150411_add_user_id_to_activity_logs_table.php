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
        Schema::table('activity_logs', function (Blueprint $table) {
            // اضافه کردن user_id
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->onDelete('set null');

            // اضافه کردن ایندکس برای بهینه‌سازی
            $table->index('user_id');
            $table->index('created_at');
            $table->index(['user_id', 'created_at']);
            $table->index('model_type');
            $table->index('action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            // حذف ایندکس‌ها
            $table->dropIndex(['user_id']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['user_id', 'created_at']);
            $table->dropIndex(['model_type']);
            $table->dropIndex(['action']);

            // حذف کلید خارجی و ستون
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
