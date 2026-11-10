<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'super_admin'])->default('admin')->after('password');
            $table->boolean('is_active')->default(true)->after('role');
            $table->json('last_logins')->nullable()->after('is_active');
        });

        // ایجاد سوپرادمین پیش‌فرض (اگر ایجاد نشده باشد)
        $existingSuperAdmin = DB::table('users')->where('email', 'superadmin@example.com')->first();
        if (!$existingSuperAdmin) {
            DB::table('users')->insert([
                'name' => 'Super Admin',
                'email' => 'superadmin@example.com',
                'email_verified_at' => null,
                'password' => Hash::make('12345678'),
                'role' => 'super_admin',
                'is_active' => true,
                'last_logins' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active', 'last_logins']);
        });
    }
};
