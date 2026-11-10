<?php

namespace App\Http\Controllers\Bio;

use App\Http\Controllers\Controller;
use App\Models\Bio\BioProfile;
use App\Models\Bio\BioLink;
use App\Models\Bio\BioVisit;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
وظایف:

نمایش پروفایل Bio
بررسی وضعیت (published)
هندل Private Bio (رمز)
ثبت visit
ActivityLog
*/

class BioPublicController extends Controller
{
    /**
     * نمایش صفحه عمومی Bio با slug
     */
    public function show(Request $request, string $slug)
    {
        $profile = BioProfile::with(['links' => function ($q) {
            $q->where('is_active', true)->orderBy('sort_order');
        }, 'settings'])
            ->where(function ($query) use ($slug) {
                $query->where('slug', $slug)
                    ->orWhere('custom_slug', $slug);
            })
            ->where('status', 'published')
            ->firstOrFail();

        $this->recordVisit($profile, $request);

        $identifier = $profile->custom_slug ?: $profile->slug;
        ActivityLog::record('visited', $identifier, $profile->id);

        $hasPassword = $profile->settings && $profile->settings->page_password;
        $hasAccess   = $request->session()->get("bio_access_{$profile->id}", false);

        // برای نمایش قالب ها
        $template = $profile->settings->template ?? 'default';

        $view = "bio.template.show-{$template}";
        if (!view()->exists($view)) {
            $view = 'bio.show';
        }

        return view($view, compact('profile', 'hasPassword', 'hasAccess'));
    }

    public function verifyPassword(Request $request, string $slug)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $profile = BioProfile::where(function ($query) use ($slug) {
            $query->where('slug', $slug)
                ->orWhere('custom_slug', $slug);
        })
            ->firstOrFail();

        if (
            !$profile->settings ||
            !Hash::check($request->password, $profile->settings->page_password)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'رمز عبور اشتباه است'
            ], 422);
        }

        $request->session()->put("bio_access_{$profile->id}", true);

        return response()->json(['success' => true]);
    }

    public function getContent(Request $request, string $slug)
    {
        $profile = BioProfile::with(['links' => function ($q) {
            $q->where('is_active', true)->orderBy('sort_order');
        }, 'settings'])
            ->where(function ($query) use ($slug) {
                $query->where('slug', $slug)
                    ->orWhere('custom_slug', $slug);
            })
            ->firstOrFail();

        // بررسی رمز دار بودن یا نداشتن رمز
        $hasPassword = $profile->settings && $profile->settings->page_password;
        if ($hasPassword && !$request->session()->get("bio_access_{$profile->id}")) {
            return response()->json([
                'success' => false,
                'message' => 'دسترسی مجاز نیست'
            ], 403);
        }

        $html = view('bio.content', compact('profile'))->render();

        return response()->json([
            'success' => true,
            'html'    => $html
        ]);
    }

    /**
     * هدایت لینک کوتاه داخلی Bio
     */
    public function redirectLink(Request $request, string $code)
    {
        $link = BioLink::where('short_code', $code)
            ->where('is_active', true)
            ->firstOrFail();

        ActivityLog::record('link_clicked', $link, $link->id);

        return redirect($link->url);
    }

    /**
     * ثبت بازدید صفحه Bio
     */
    protected function recordVisit(BioProfile $profile, Request $request): void
    {
        BioVisit::create([
            'profile_id' => $profile->id,
            'ip_address' => $request->ip(),
            'device'     => str_contains($request->userAgent() ?? '', 'Mobile') ? 'mobile' : 'desktop',
            'browser'    => $request->userAgent() ?? 'unknown',
        ]);
    }
}
