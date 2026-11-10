<?php

namespace App\Http\Controllers\AdvancedLinks;

use App\Http\Controllers\Controller;
use App\Models\AdvancedLink;
use App\Models\AdvancedLinkVisit;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdvancedLinkRedirectController extends Controller
{
    public function show(Request $request, string $code)
    {
        $link = AdvancedLink::where('short_code', $code)->firstOrFail();



        // وضعیت کلی
        if (! $link->is_active) {
            return $this->renderDisabled($link);
        }
        if ($link->isExpired()) {
            ActivityLog::record('expired', $link->short_code, $link->id);
            return $this->renderExpired($link);
        }
        if ($link->is_protected) {
            // اگر قبلاً مجاز شده
            if (! $this->hasSessionAccess($request, $link)) {
                // نمایش صفحه ورود رمز
                return view('advanced-links.access', compact('link'));
            }
        }

        // ثبت بازدید موفق و ریدایرکت
        $this->logVisit($request, $link, true);

        $link->increment('visits_count');
        $link->last_accessed_at = now();
        $link->save();

        ActivityLog::record('redirect', $link->short_code, $link->id);

        return redirect()->away($link->original_url);
    }

    protected function hasSessionAccess(Request $request, AdvancedLink $link): bool
    {
        return (bool) $request->session()->get("al_access_{$link->id}", false);
    }

    protected function renderExpired(AdvancedLink $link)
    {
        return response()->view('advanced-links.expired', compact('link'), 410);
    }

    protected function renderDisabled(AdvancedLink $link)
    {
        return response()->view('advanced-links.disabled', compact('link'), 403);
    }

    protected function logVisit(Request $request, AdvancedLink $link, bool $success): void
    {
        AdvancedLinkVisit::create([
            'advanced_link_id' => $link->id,
            'ip'         => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'referrer'   => (string) $request->headers->get('referer'),
            'is_success' => $success,
        ]);
    }
}
