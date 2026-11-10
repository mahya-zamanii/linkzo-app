<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait UserOwnershipTrait
{
    /**
     * Boot the trait (به طور خودکار به مدل اضافه می‌شود)
     */
    protected static function bootUserOwnershipTrait()
    {
        static::addGlobalScope('user_ownership', function ($query) {
            $user = Auth::user();

            // اگر کاربر لاگین نکرده، محدودیت اعمال نکن (یا خالی برگردون)
            if (!$user) {
                return;
            }

            // اگر سوپرادمین است، همه چیز را نشان بده (بدون محدودیت)
            if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
                return;
            }

            // ادمین عادی و کاربر عادی: فقط داده‌های خودشان
            $query->where('user_id', $user->id);
        });
    }

    /**
     * بررسی مالکیت یک رکورد (برای عملیات delete/update)
     */
    public function isOwnedByCurrentUser()
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return true;
        }

        return $this->user_id === $user->id;
    }
}
