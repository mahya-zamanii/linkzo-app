<?php

namespace App\Observers;

use Illuminate\Support\Facades\Auth;

class UserIdObserver
{
    /**
     * قبل از ایجاد هر مدل، user_id را پر کن
     */
    public function creating($model)
    {
        if (Auth::check() && !$model->user_id) {
            $model->user_id = Auth::id();
        }
    }

    /**
     * قبل از به‌روزرسانی (اختیاری)
     */
    public function updating($model)
    {
        // اگر نیاز داری که user_id تغییر نکند
        if ($model->isDirty('user_id') && !Auth::user()->isSuperAdmin()) {
            $model->user_id = $model->getOriginal('user_id');
        }
    }
}
