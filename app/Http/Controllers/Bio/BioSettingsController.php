<?php

namespace App\Http\Controllers\Bio;

use App\Http\Controllers\Controller;
use App\Models\Bio\BioProfile;
use App\Models\Bio\BioSetting;
use App\Models\Bio\BioLink;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
وظایف:

ویرایش تنظیمات Bio
آپلود فونت سفارشی
ذخیره SEO + OG
فعال‌سازی Private Bio (رمزدار)
ذخیره content_blocks
ActivityLog
*/

class BioSettingsController extends Controller
{
    public function edit(BioProfile $profile)
    {
        $this->authorizeProfile($profile);

        $settings = $profile->settings ?? new BioSetting(['profile_id' => $profile->id]);

        $links = $profile->links()->orderBy('sort_order')->get();

        return view('bio.edit', compact('profile', 'settings', 'links'));
    }

    public function update(Request $request, BioProfile $profile)
    {
        $this->authorizeProfile($profile);

        $request->validate([
            'title'                 => 'required|string|max:255',
            'phone'                 => 'nullable|string|max:13|regex:/^[0-9\s\-\+\(\)]+$/',
            'description'           => 'nullable|string|max:1000',
            'avatar'                => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'status'                => 'required|in:draft,published',
            'background_image'      => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'custom_font'           => 'nullable|file|mimes:ttf,otf,woff,woff2|max:5120',
            'og_image'              => 'nullable|image|max:2048',
            'template'              => 'nullable|string|max:100',
            'background_color'      => 'nullable|string|max:20',
            'button_color'          => 'nullable|string|max:20',
            'text_color'            => 'nullable|string|max:20',
            'button_text_color'     => 'nullable|string|max:20',
            'meta_title'            => 'nullable|string|max:255',
            'meta_description'      => 'nullable|string|max:500',
            'og_title'              => 'nullable|string|max:255',
            'og_description'        => 'nullable|string|max:500',
            'page_password'         => 'nullable|string|min:4',
            'content_blocks'        => 'nullable|array',
            'links'                 => 'nullable|array',
            'links.*.id'            => 'nullable|exists:bio_links,id',
            'links.*.title'         => 'required_with:links.*.id|string|max:255',
            'links.*.url'           => 'required_with:links.*.id|string|min:3',
            'new_links'             => 'nullable|array',
            'new_links.*.title'     => 'required_with:new_links|string|max:255',
            'new_links.*.url'       => 'required_with:new_links|string|min:3',
            'links.*.is_active'     => 'nullable|in:0,1',
            'new_links.*.is_active' => 'nullable|in:0,1',
            'button_radius'         => 'nullable|string|max:20',
            'allow_index'           => 'nullable|in:0,1',
            'custom_slug'           => ['nullable', 'string', 'max:100', 'regex:/^[a-z0-9\-_]+$/',
                Rule::unique('bio_profiles', 'custom_slug')->ignore($profile->id),],
        ]);

        // ذخیره عنوان قدیمی برای مقایسه
        $oldTitle = $profile->title;
        $oldSlug = Str::slug($oldTitle) . '-' . $profile->id;

        $profile->update($request->only(['title', 'phone', 'description', 'status', 'custom_slug']));

        // محاسبه اسلاگ جدید بعد از بروزرسانی
        $newSlug = Str::slug($profile->title) . '-' . $profile->id;
        $folderName = $newSlug;
        $basePath = public_path("assets/images/bio/{$folderName}");
        // اگر عنوان تغییر کرده باشد، پوشه را مدیریت کنیم
        if ($oldSlug !== $newSlug) {
            $oldFolderPath = public_path("assets/images/bio/{$oldSlug}");
            $newFolderPath = public_path("assets/images/bio/{$newSlug}");
            if (File::exists($oldFolderPath)) {
                // اگر پوشه جدید از قبل وجود دارد، حذفش کنیم
                if (File::exists($newFolderPath)) {
                    File::deleteDirectory($newFolderPath);
                }

                // انتقال پوشه قدیمی به جدید
                File::moveDirectory($oldFolderPath, $newFolderPath);

                // بروزرسانی مسیرها در دیتابیس
                if ($profile->avatar) {
                    $profile->avatar = str_replace($oldSlug . '/', $newSlug . '/', $profile->avatar);
                }

                $settings = $profile->settings;
                if ($settings) {
                    if ($settings->background_image) {
                        $settings->background_image = str_replace($oldSlug . '/', $newSlug . '/', $settings->background_image);
                    }
                    if ($settings->custom_font_path ?? false) {
                        $settings->custom_font_path = str_replace($oldSlug . '/', $newSlug . '/', $settings->custom_font_path);
                    }
                    if ($settings->og_image ?? false) {
                        $settings->og_image = str_replace($oldSlug . '/', $newSlug . '/', $settings->og_image);
                    }
                    $settings->saveQuietly();
                }

                $profile->saveQuietly();
            }
        }

        // ایجاد پوشه جدید اگر وجود نداشته باشد
        if (!File::exists($basePath)) {
            File::makeDirectory($basePath, 0755, true);
        }

        // آپلود آواتار جدید
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            $ext = $avatar->getClientOriginalExtension();
            $avatarName = "avatar-{$profile->id}-" . time() . ".{$ext}";
            $avatar->move($basePath, $avatarName);

            if ($profile->avatar) {
                $oldAvatarPath = public_path("assets/images/bio/{$profile->avatar}");
                if (File::exists($oldAvatarPath)) {
                    File::delete($oldAvatarPath);
                }
            }

            $profile->avatar = "{$folderName}/{$avatarName}";
            $profile->saveQuietly();
        }

        // جمع‌آوری داده‌های تنظیمات
        $settingsData = $request->only([
            'template', 'background_color', 'button_color', 'text_color', 'button_text_color',
            'meta_title', 'meta_description', 'og_title', 'og_description', 'button_radius', 'allow_index',
        ]);

        //  checkbox اگر تیک نخورد ارسال نمی‌شود
        $settingsData['allow_index'] = $request->has('allow_index') ? 1 : 0;

        // آپلود background_image جدید
        if ($request->hasFile('background_image')) {
            $file = $request->file('background_image');
            $ext = $file->getClientOriginalExtension();
            $fileName = "bg-{$profile->id}-" . time() . ".{$ext}";
            $file->move($basePath, $fileName);

            $settings = $profile->settings;
            if ($settings && $settings->background_image) {
                $oldBgPath = public_path("assets/images/bio/{$settings->background_image}");
                if (File::exists($oldBgPath)) {
                    File::delete($oldBgPath);
                }
            }

            $settingsData['background_image'] = "{$folderName}/{$fileName}";
        }

        // آپلود custom_font جدید
        if ($request->hasFile('custom_font')) {
            $file = $request->file('custom_font');
            $ext = $file->getClientOriginalExtension();
            $fileName = "font-{$profile->id}" . ".{$ext}";
            $file->move($basePath, $fileName);

            $settings = $profile->settings;
            if ($settings && $settings->custom_font_path) {
                $oldFontPath = public_path("assets/images/bio/{$settings->custom_font_path}");
                if (File::exists($oldFontPath)) {
                    File::delete($oldFontPath);
                }
            }

            $settingsData['custom_font_path'] = "{$folderName}/{$fileName}";

            // ─── تولید خودکار font_family ───────────────────────────────
            $settingsData['font_family'] = 'font_' . $profile->id;
        }

        // آپلود og_image جدید
        if ($request->hasFile('og_image')) {
            $file = $request->file('og_image');
            $ext = $file->getClientOriginalExtension();
            $fileName = "og-{$profile->id}-" . time() . ".{$ext}";
            $file->move($basePath, $fileName);


            // حذف og_image قبلی اگر وجود داشته باشد
            $settings = $profile->settings;
            if ($settings && $settings->og_image) {
                $oldOgPath = public_path("assets/images/bio/{$settings->og_image}");
                if (File::exists($oldOgPath)) {
                    File::delete($oldOgPath);
                }
            }

            $settingsData['og_image'] = "{$folderName}/{$fileName}";
        }

        // رمز صفحه
        if ($request->filled('page_password')) {
            $settingsData['page_password'] = Hash::make($request->page_password);
        }

        // بلاک‌های محتوا
        if ($request->filled('content_blocks')) {
            $settingsData['content_blocks'] = $request->input('content_blocks');
        }

        // ذخیره یا بروزرسانی تنظیمات
        $profile->settings()->updateOrCreate(['profile_id' => $profile->id], $settingsData);

        // مدیریت لینک‌ها (ویرایش/اضافه)
        if ($request->filled('links') && is_array($request->input('links'))) {
            foreach ($request->input('links') as $linkId => $linkData) {
                $link = BioLink::where('id', $linkId)
                    ->where('profile_id', $profile->id)
                    ->first();

                if ($link) {
                    $linkData['is_active'] = isset($linkData['is_active']) ? (int)$linkData['is_active'] : 0;

                    if (isset($linkData['url'])) {
                        $url = trim($linkData['url']);

                        $url = preg_replace('#^https?://#i', '', $url);
                        $url = 'https://' . $url;

                        $linkData['url'] = $url;

                        if ($url !== $link->url) {
                            $linkData['icon'] = BioLink::detectIcon($url);
                        }
                    }

                    $link->update($linkData);
                }
            }
        }

        if ($request->filled('new_links') && is_array($request->input('new_links'))) {
            foreach ($request->input('new_links') as $index => $newLink) {
                if (!empty($newLink['title']) && !empty($newLink['url'])) {
                    $url = trim($newLink['url']);

                    $url = preg_replace('#^https?://#i', '', $url);
                    $url = 'https://' . $url;

                    BioLink::create([
                        'profile_id' => $profile->id,
                        'title'      => $newLink['title'],
                        'url'        => $url,
                        'icon'       => BioLink::detectIcon($url),
                        'is_active'  => $newLink['is_active'] ?? 1,
                        'sort_order' => $profile->links()->count() + $index + 1,
                    ]);
                }
            }
        }

        $identifier = $profile->custom_slug ?: $profile->slug;
        ActivityLog::record('updated', $identifier, $profile->id);

        // ریدایرکت به صفحه index
        return redirect()->route('bio.index')->with('success', 'تغییرات با موفقیت ذخیره شد');
    }

    public function updateLinkSort(Request $request, BioProfile $profile)
    {
        $this->authorizeProfile($profile);

        $request->validate([
            'links' => 'required|array',
            'links.*' => 'exists:bio_links,id',
        ]);

        foreach ($request->links as $index => $linkId) {
            BioLink::where('id', $linkId)
                ->where('profile_id', $profile->id)
                ->update(['sort_order' => $index + 1]);
        }

        $identifier = $profile->custom_slug ?: $profile->slug;
        ActivityLog::record('sorted_links', $identifier, $profile->id);

        return response()->json([
            'success' => true,
            'message' => 'ترتیب لینک‌ها با موفقیت ذخیره شد'
        ]);
    }

    public function checkCustomSlugAvailability(Request $request, BioProfile $profile)
    {
        $request->validate([
            'custom_slug' => ['nullable', 'string', 'max:100', 'regex:/^[a-z0-9\-_]+$/',],
        ]);

        $exists = BioProfile::where('custom_slug', $request->custom_slug)
            ->where('id', '!=', $profile->id)
            ->exists();

        return response()->json([
            'available' => !$exists,
            'message'   => $exists
                ? 'این آدرس قبلاً توسط شخص دیگری انتخاب شده است.'
                : 'این آدرس قابل استفاده است ✓',
        ]);
    }

    protected function authorizeProfile(BioProfile $profile): void
    {
        if (!auth()->user()->isSuperAdmin() && $profile->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
