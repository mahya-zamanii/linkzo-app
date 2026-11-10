<?php

namespace App\Http\Controllers\AdvancedLinks;

use App\Http\Controllers\Controller;
use App\Models\AdvancedLink;
use App\Models\AdvancedLinkVisit;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdvancedLinkAccessController extends Controller
{
    public function verify(Request $request, string $code)
    {
        $request->validate([
            'password' => 'required|string|max:255',
        ], [
            'password.required' => 'وارد کردن رمز الزامی است.',
        ]);

        $link = AdvancedLink::where('short_code', $code)->firstOrFail();

        // چک فعال/انقضا
        if (! $link->is_active) {
            return response()->view('advanced-links.disabled', compact('link'), 403);
        }
        if ($link->isExpired()) {
            ActivityLog::record('expired', $link->short_code, $link->id);
            return response()->view('advanced-links.expired', compact('link'), 410);
        }

        // قفل موقت؟
        if ($link->isLocked()) {
            $remaining = $link->lock_until->diffForHumans();
            throw ValidationException::withMessages([
                'password' => "به علت تلاش‌های ناموفق، ورود تا {$remaining} مسدود است.",
            ]);
        }

        $ok = $link->is_protected && $link->password_hash && Hash::check($request->password, $link->password_hash);

        if (! $ok) {
            $link->failed_attempts += 1;

            if ($link->failed_attempts >= $link->max_attempts) {
                // قفل 15 دقیقه
                $link->lock_until = now()->addMinutes(15);
                $link->failed_attempts = 0; // ریست برای دوره بعد
            }

            $link->save();

            AdvancedLinkVisit::create([
                'advanced_link_id' => $link->id,
                'ip'         => $request->ip(),
                'user_agent' => (string)$request->userAgent(),
                'referrer'   => (string)$request->headers->get('referer'),
                'is_success' => false,
            ]);

            ActivityLog::record('denied', $link->short_code, $link->id);

            throw ValidationException::withMessages([
                'password' => 'رمز صحیح نیست.',
            ]);
        }

        // موفق
        $request->session()->put("al_access_{$link->id}", true);
        $link->failed_attempts = 0;
        $link->lock_until = null;
        $link->save();

        ActivityLog::record('granted', $link->short_code, $link->id);

        // ثبت بازدید موفق و ریدایرکت
        AdvancedLinkVisit::create([
            'advanced_link_id' => $link->id,
            'ip'         => $request->ip(),
            'user_agent' => (string)$request->userAgent(),
            'referrer'   => (string)$request->headers->get('referer'),
            'is_success' => true,
        ]);

        $link->increment('visits_count');
        $link->last_accessed_at = now();
        $link->save();

        return redirect()->away($link->original_url);
    }
}
