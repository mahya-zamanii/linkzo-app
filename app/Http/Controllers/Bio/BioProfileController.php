<?php

namespace App\Http\Controllers\Bio;

use App\Http\Controllers\Controller;
use App\Models\Bio\BioProfile;
use App\Models\Bio\BioSetting;
use App\Models\Bio\BioLink;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class BioProfileController extends Controller
{


    public function index()
    {
        $query = BioProfile::with(['user', 'settings', 'links'])->withCount('visits');

        if (!auth()->user()->isSuperAdmin()) {
            $query->where('user_id', auth()->id());
        }

        $profiles = $query->latest()->get();

        return view('bio.index', compact('profiles'));
    }

    public function create()
    {
        return view('bio.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'               => 'required|string|max:255',
            'phone'               => 'nullable|string|max:13|regex:/^[0-9\s\-\+\(\)]+$/',
            'description'         => 'nullable|string|max:1000',
            'avatar'              => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'links'               => 'nullable|array',
            'links.*.title'       => 'required_with:links|string|max:255',
            'links.*.url'         => 'required_with:links|string|min:3',
            'background_image'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'template'            => 'nullable|string|max:100',
            'background_color'    => 'nullable|string|max:20',
            'button_color'        => 'nullable|string|max:20',
        ]);

        $profileData = $request->only('title', 'description', 'phone');
        $profileData['slug']    = Str::slug($request->title) . '-' . Str::random(6);
        $profileData['user_id'] = auth()->id();
        $profileData['status']  = 'published';

        $profile = BioProfile::create($profileData);

        // ایجاد پوشه
        $folderName = Str::slug($profile->title) . '-' . $profile->id;

        $basePath = public_path("assets/images/bio/{$folderName}");

        if (!File::exists($basePath)) {
            File::makeDirectory($basePath, 0755, true);
        }

        // آپلود آواتار
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            $ext = $avatar->getClientOriginalExtension();
            $avatarName = "avatar-{$profile->id}-" . time() . ".{$ext}";
            $avatar->move($basePath, $avatarName);
            $profile->avatar = "{$folderName}/{$avatarName}";
            $profile->saveQuietly();
        }

        // ایجاد تنظیمات اولیه
        $settingsData = [
            'profile_id'         => $profile->id,
            'template'           => $request->input('template', 'default'),
            'background_color'   => $request->input('background_color', '#f8f9fa'),
            'button_color'       => $request->input('button_color', '#0d6efd'),
        ];

        // آپلود تصویر پس‌زمینه اولیه
        if ($request->hasFile('background_image')) {
            $file = $request->file('background_image');
            $ext = $file->getClientOriginalExtension();
            $fileName = "bg-{$profile->id}-" . time() . ".{$ext}";
            $file->move($basePath, $fileName);
            $settingsData['background_image'] = "{$folderName}/{$fileName}";
        }

        // تنظیمات دیفالت بلاک محتوا
        BioSetting::create($settingsData);

        // ذخیره لینک‌های اولیه
        if ($request->filled('links') && is_array($request->input('links'))) {
            foreach ($request->input('links') as $index => $linkData) {
                if (!empty($linkData['title']) && !empty($linkData['url'])) {
                    $url = trim($linkData['url']);

                    if (!preg_match('#^https?://#i', $url)) {
                        $url = 'https://' . $url;
                    }

                    BioLink::create([
                        'profile_id' => $profile->id,
                        'title'      => $linkData['title'],
                        'url'        => $url,
                        'icon'       => BioLink::detectIcon($url),
                        'sort_order' => $index + 1,
                        'is_active'  => true,
                    ]);
                }
            }
        }

        $identifier = $profile->custom_slug ?: $profile->slug;
        ActivityLog::record('created', $identifier, $profile->id);

        return redirect()->route('bio.index')
            ->with('success', 'Bio شما با موفقیت ساخته شد!');
    }

    public function destroy(BioProfile $profile)
    {
        $this->authorizeProfile($profile);

        // حذف پوشه تصاویر
        if ($profile->avatar) {
            $folder = dirname($profile->avatar);
            $folderPath = base_path("/assets/images/bio/{$folder}");
            if (file_exists($folderPath)) {
                File::deleteDirectory($folderPath);
            }
        }

        $profile->delete();

        $identifier = $profile->custom_slug ?: $profile->slug;
        ActivityLog::record('deleted', $identifier, $profile->id);

        return back()->with('success', 'پروفایل حذف شد');
    }

    protected function authorizeProfile(BioProfile $profile): void
    {
        if (!auth()->user()->isSuperAdmin() && $profile->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
