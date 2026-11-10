<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * لیست جدول‌هایی که نیاز به user_id دارند
     */
    protected array $tables = [
        'links',
        'bio_links',
        'bio_settings',
        'bulk_qrs',
        'bulk_qr_items',
        'contact_qrs',
    ];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'user_id')) {
                Schema::table($table, function (Blueprint $blueprint) use ($table) {
                    // اضافه کردن user_id
                    $blueprint->foreignId('user_id')
                        ->nullable()
                        ->after('id')
                        ->constrained('users')
                        ->onDelete('cascade');

                    // اضافه کردن ایندکس روی user_id
                    $blueprint->index('user_id');
                });

                // اگر جدول خالی نیست، رکوردهای موجود را به اولین کاربر متصل کن
                $count = DB::table($table)->count();
                if ($count > 0) {
                    $firstUserId = DB::table('users')->value('id');
                    if ($firstUserId) {
                        DB::table($table)->update(['user_id' => $firstUserId]);
                    }
                }
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'user_id')) {
                Schema::table($table, function (Blueprint $blueprint) {
                    $blueprint->dropForeign(['user_id']);
                    $blueprint->dropColumn('user_id');
                });
            }
        }
    }
};
