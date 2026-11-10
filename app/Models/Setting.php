<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_title',
        'logo_path',
        'favicon_path',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * دریافت تنظیمات سایت (همیشه اولین رکورد)
     * این متد به شما اجازه می‌دهد به راحتی تنظیمات را دریافت کنید
     */
    public static function getSettings()
    {
        return self::first();
    }

    /**
     * به‌روزرسانی تنظیمات (همیشه اولین رکورد را آپدیت می‌کند)
     */
    public static function updateSettings(array $data)
    {
        $settings = self::first();
        if ($settings) {
            $settings->update($data);
        }
        return $settings;
    }
}
