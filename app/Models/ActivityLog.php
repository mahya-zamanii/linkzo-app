<?php
// edit s.a.m
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ActivityLog extends Model
{
    protected $fillable = ['action', 'model_type', 'model_id', 'description', 'user_id'];

    // تعداد آیتم برای paginate در صفحه پروفایل
    const PAGINATION_COUNT = 30;

    /**
     * ارتباط با مدل User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * ثبت لاگ برای اقدامات مختلف
     *
     * @param string $action نوع عملیات (created, updated, deleted, etc.)
     * @param mixed $model مدل مورد نظر
     * @param int $modelId شناسه مدل
     * @return ActivityLog
     */

    public static function getPublicPath() {
        // چک کردن مسیرهای محتمل
        $possiblePaths = [
            base_path('public'),
            base_path('../public_html'),
            base_path('../public'),
            $_SERVER['DOCUMENT_ROOT'],
        ];

        foreach ($possiblePaths as $path) {
            if (is_dir($path) && is_writable($path)) {
                return $path;
            }
        }

        // اگر هیچکدام نبود، از storage استفاده کن
        return storage_path('logs');
    }

    public static function record($action, $model, $modelId)
    {
        // دریافت اسم مدل به صورت خودکار
        $modelType = class_basename($model);

        // تبدیل عملیات به فارسی
        $actionText = match ($action) {
            'show', 'visited', 'visit', 'view', 'viewed', 'seen', 'display', 'displayed' => 'مشاهده شد',
            'configured', 'configure', 'settings_updated', 'setting_updated' => 'تنظیمات به‌روزرسانی شد',
            'deactivated', 'deactivate', 'disabled', 'disable', 'blocked', 'block' => 'غیرفعال شد',
            'granted', 'accessed', 'access_granted', 'permitted', 'allowed' => 'دسترسی مجاز شد',
            'confirmed', 'confirm', 'approved', 'approve', 'verified', 'verify' => 'تایید شد',
            'created', 'create', 'generated', 'added', 'add', 'stored', 'store' => 'ایجاد شد',
            'changed', 'change', 'switched', 'switch', 'toggled', 'toggle' => 'تغییر یافت',
            'rejected', 'reject', 'declined', 'decline', 'cancelled', 'cancel' => 'رد شد',
            'deleted', 'delete', 'destroyed', 'destroy', 'removed', 'remove' => 'حذف شد',
            'denied', 'access_denied', 'forbidden', 'rejected_access' => 'دسترسی رد شد',
            'copied', 'copy', 'duplicated', 'duplicate', 'cloned', 'clone' => 'کپی شد',
            'updated', 'update', 'edited', 'edit', 'modified', 'modify' => 'ویرایش شد',
            'activated', 'reactivated', 'activate', 'enabled', 'enable' => 'فعال شد',
            'sent', 'send', 'submitted', 'submit', 'emailed', 'email' => 'ارسال شد',
            'qr_generated', 'qrcode_generated', 'qr_created' => 'QRCode ایجاد شد',
            'redirected_to_url', 'redirected_to_link' => 'به لینک مقصد هدایت شد',
            'downloaded', 'download', 'exported', 'export' => 'دانلود شد',
            'login', 'logged_in', 'signin', 'authenticated' => 'وارد شد',
            'moved', 'move', 'transferred', 'transfer' => 'انتقال یافت',
            'backuped', 'backup', 'restored', 'restore' => 'بازیابی شد',
            'redirect', 'redirected', 'redirecting' => 'هدایت شد',
            'failed', 'error', 'exception' => 'با خطا مواجه شد',
            'registered', 'register', 'signup' => 'ثبت‌نام کرد',
            'logout', 'logged_out', 'signout' => 'خارج شد',
            'forward', 'forwarded' => 'به مقصد هدایت شد',
            'sorted_links' => 'پیوندهای مرتب شده',
            'uploaded', 'upload' => 'آپلود شد',
            'expired', 'expire' => 'منقضی شد',
            'locked', 'lock' => 'قفل شد',
            default => $action
        };

        // ساخت پیام لاگ
        $message = "رکوردی از {$modelType} {$actionText}";

        // ثبت لاگ در دیتابیس
        $log = self::create([
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'description' => $message,
            'user_id' => Auth::id(),
        ]);

        // آماده‌سازی لاگ برای ذخیره در فایل
        $logEntry = sprintf(
            "[%s] User: %s, Action: %s, Model: %s, Model ID: %s, Description: %s\n",
            now()->timezone('Asia/Tehran')->format('Y/m/d H:i:s'),
            Auth::user() ? Auth::user()->name : 'Unknown',
            $action,
            $modelType,
            $modelId,
            $message
        );

        // ذخیره لاگ
        try {
            $publicPath = self::getPublicPath();
            $logFilePath = $publicPath . '/logs.txt';

            file_put_contents($logFilePath, $logEntry, FILE_APPEND | LOCK_EX);
        } catch (\Exception $e) {
            \Log::error('Failed to write to logs.txt: ' . $e->getMessage());
        }

        return $log;
    }
}
