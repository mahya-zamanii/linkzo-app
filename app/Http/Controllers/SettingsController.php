<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class SettingsController extends Controller
{
    /**
     * به‌روزرسانی تنظیمات
     */
    public function update(Request $request)
    {
        // فقط سوپرادمین اجازه دارد
        if (!auth()->user()->isSuperAdmin()) {
            abort(403);
        }

        $request->validate([
            'site_title' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,ico,webp|max:1024',
        ]);

        $settings = Setting::getSettings();

        $data = [
            'site_title' => $request->site_title,
        ];

        // ========== آپلود لوگو ==========
        if ($request->hasFile('logo')) {
            // حذف لوگوی قبلی اگر وجود داشت
            if ($settings->logo_path && file_exists(public_path($settings->logo_path))) {
                unlink(public_path($settings->logo_path));
            }

            $logo = $request->file('logo');
            $ext = $logo->getClientOriginalName();
            $logoName = 'logo-' . $ext;
            $logoPath = 'assets/images/setting/' . $logoName;

            // انتقال فایل به مسیر مورد نظر
            $logo->move(base_path('../assets/images/setting'), $logoName);

            $data['logo_path'] = $logoPath;
        }

        // ========== آپلود فاوآیکون ==========
        if ($request->hasFile('favicon')) {
            // حذف فاوآیکون قبلی اگر وجود داشت
            if ($settings->favicon_path && file_exists(public_path($settings->favicon_path))) {
                unlink(public_path($settings->favicon_path));
            }

            $favicon = $request->file('favicon');
            $ext = $favicon->getClientOriginalName();
            $faviconName = 'favicon-' . $ext;
            $faviconPath = 'assets/images/setting/' . $faviconName;

            // انتقال فایل به مسیر مورد نظر
            $favicon->move(base_path('../assets/images/setting'), $faviconName);

            $data['favicon_path'] = $faviconPath;
        }

        $settings->update($data);

        ActivityLog::record('updated', $settings, $settings->id);

        return redirect()->route('profile.edit')
            ->with('settings_success', 'تنظیمات سایت با موفقیت به‌روزرسانی شد.');
    }
}
