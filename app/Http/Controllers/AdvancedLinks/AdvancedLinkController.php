<?php

namespace App\Http\Controllers\AdvancedLinks;

use App\Http\Controllers\Controller;
use App\Models\AdvancedLink;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AdvancedLinkController extends Controller
{
    /**
     * نمایش لیست لینک‌های پیشرفته کاربر
     */
    public function index()
    {
        $query = AdvancedLink::query();

        if (!auth()->user()->isSuperAdmin()) {
            $query->where('user_id', auth()->id());
        }

        $links = AdvancedLink::with('user')->latest()->get();

        return view('advanced-links.index', compact('links'));
    }

    /**
     * فرم ساخت لینک جدید
     */
    public function create()
    {
        return view('advanced-links.create');
    }

    /**
     * ذخیره لینک پیشرفته جدید
     */
    public function store(Request $request)
    {

        $request->merge([
            'is_protected' => $request->boolean('is_protected'),
            'is_expires'   => $request->boolean('is_expires'),
        ]);

        $validated = $request->validate([
            'original_url'  => 'required|url|max:2048',
            'description'   => 'nullable|string|max:255',
            'short_code'    => 'nullable|string|max:64|alpha_dash|unique:advanced_links,short_code',

            'is_protected'  => 'boolean',
            'password'      => 'nullable|string|max:255',

            'is_expires'    => 'boolean',
            'expire_mode'   => 'nullable|in:date,duration',
            'expire_at'     => 'nullable|date',
            'expire_days'   => 'nullable|integer|min:0',
            'expire_hours'  => 'nullable|integer|min:0|max:1000',
            'expire_minutes'=> 'nullable|integer|min:0|max:60000',
        ]);


        $shortCode = $validated['short_code'] ?? Str::random(6);

        $link = new AdvancedLink();
        $link->user_id      = auth()->id();
        $link->original_url = $validated['original_url'];
        $link->short_code   = $shortCode;
        $link->description  = $validated['description'] ?? null;
        $link->is_protected = $request->boolean('is_protected');
        $link->is_active    = true;

        // 🔐 رمزدار
        if ($link->is_protected) {
            if (empty($validated['password'])) {
                return back()
                    ->withErrors(['password' => 'برای لینک رمزدار، وارد کردن رمز الزامی است.'])
                    ->withInput();
            }
            $link->password_hash = Hash::make($validated['password']);
        }

        // ⏰ زمان‌دار
        if ($request->boolean('is_expires')) {
            $link->expire_mode = $validated['expire_mode'] ?? 'date';
            if ($link->expire_mode === 'date') {
                $link->expire_at = $validated['expire_at'];
            } else {
                $link->expire_days    = $validated['expire_days'] ?? 0;
                $link->expire_hours   = $validated['expire_hours'] ?? 0;
                $link->expire_minutes = $validated['expire_minutes'] ?? 0;
                $link->computeExpireAtFromDuration(); // متد داخل مدل
            }
        }

        $link->save();

        ActivityLog::record('created', 'کدکوتاه پیشرفته '.$link->short_code, $link->id);

        return redirect()->route('advanced-links.index')
            ->with('success', "✅ لینک پیشرفته ساخته شد: " . url("/al/{$shortCode}"));
    }

    /**
     * نمایش جزئیات لینک + آمار و نمودار
     */
    public function show(AdvancedLink $link)
    {
        $this->authorizeOwner($link);

        $recentVisits = $link->visits()->latest()->limit(50)->get();

        // ۱۴ روز اخیر
        $days = 14;
        $labels = $successData = $failedData = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->startOfDay();
            $labels[] = $date->format('m/d');

            $successCount = $link->visits()
                ->whereBetween('created_at', [$date, $date->copy()->endOfDay()])
                ->where('is_success', true)->count();

            $failedCount = $link->visits()
                ->whereBetween('created_at', [$date, $date->copy()->endOfDay()])
                ->where('is_success', false)->count();

            $successData[] = $successCount;
            $failedData[]  = $failedCount;
        }

        return view('advanced-links.show', [
            'link'             => $link,
            'recentVisits'     => $recentVisits,
            'chartLabels'      => $labels,
            'chartDataSuccess' => $successData,
            'chartDataFailed'  => $failedData,
            'successTotal'     => array_sum($successData),
            'failedTotal'      => array_sum($failedData),
        ]);
    }

    /**
     * فرم ویرایش لینک
     */
    public function edit(AdvancedLink $link)
    {
        $this->authorizeOwner($link);
        return view('advanced-links.edit', compact('link'));
    }

    /**
     * بروزرسانی لینک پیشرفته
     */
    public function update(Request $request, AdvancedLink $link)
    {
        $this->authorizeOwner($link);

        // 🔧 تبدیل فیلدهای checkbox به boolean واقعی
        $request->merge([
            'is_protected' => $request->boolean('is_protected'),
            'is_expires'   => $request->boolean('is_expires'),
            'is_active'    => $request->boolean('is_active'),
        ]);

        $validated = $request->validate([
            'original_url'  => 'required|url|max:2048',
            'description'   => 'nullable|string|max:255',
            'short_code'    => 'required|string|max:64|alpha_dash|unique:advanced_links,short_code,' . $link->id,

            'is_protected'  => 'boolean',
            'password'      => 'nullable|string|max:255',

            'is_active'     => 'boolean',
            'is_expires'    => 'boolean',
            'expire_mode'   => 'nullable|in:date,duration',
            'expire_at'     => 'nullable|date',
            'expire_days'   => 'nullable|integer|min:0',
            'expire_hours'  => 'nullable|integer|min:0|max:1000',
            'expire_minutes'=> 'nullable|integer|min:0|max:60000',
        ]);

        // 📝 مقداردهی فیلدهای اصلی
        $link->fill([
            'original_url' => $validated['original_url'],
            'description'  => $validated['description'] ?? null,
            'short_code'   => $validated['short_code'],
            'is_protected' => $request->boolean('is_protected'),
            'is_active'    => $request->boolean('is_active'),
        ]);

        // 🔐 رمزدار
        if ($link->is_protected) {
            if (!empty($validated['password'])) {
                $link->password_hash = Hash::make($validated['password']);
            }
        } else {
            $link->password_hash = null;
        }

        // ⏰ زمان‌دار
        if ($request->boolean('is_expires')) {
            $link->expire_mode = $validated['expire_mode'] ?? 'date';
            if ($link->expire_mode === 'date') {
                $link->expire_at = $validated['expire_at'];
            } else {
                $link->expire_days    = $validated['expire_days'] ?? 0;
                $link->expire_hours   = $validated['expire_hours'] ?? 0;
                $link->expire_minutes = $validated['expire_minutes'] ?? 0;
                $link->computeExpireAtFromDuration(); // تابع داخل مدل
            }
        } else {
            $link->expire_at = null;
            $link->expire_mode = null;
        }

        $link->save();

        ActivityLog::record('updated', 'کدکوتاه پیشرفته '.$link->short_code, $link->id);

        return redirect()->route('advanced-links.show', $link)
            ->with('success', '✅ تغییرات لینک با موفقیت ذخیره شد.');
    }

    /**
     * فعال / غیرفعال کردن لینک
     */
    public function toggleActive(AdvancedLink $link)
    {
        $this->authorizeOwner($link);

        $link->is_active = ! $link->is_active;
        $link->save();

        ActivityLog::record($link->is_active ? 'reactivated' : 'deactivated', 'کدکوتاه پیشرفته '.$link->short_code, $link->id);

        return back()->with(
            'success',
            $link->is_active ? 'لینک فعال شد.' : 'لینک غیرفعال شد.'
        );
    }

    /**
     * حذف لینک
     */
    public function destroy(AdvancedLink $link)
    {
        $this->authorizeOwner($link);
        $link->delete();

        ActivityLog::record('deleted', 'کدکوتاه پیشرفته '.$link->short_code, $link->id);

        return redirect()->route('advanced-links.index')
            ->with('success', 'لینک با موفقیت حذف شد.');
    }

    /**
     * ساخت و دانلود QR
     */
    public function qr(AdvancedLink $link)
    {
        $this->authorizeOwner($link);
        ActivityLog::record('qr_generated', $link->short_code, $link->id);

        return response()->streamDownload(function () use ($link) {
            echo QrCode::size(200)->generate(url('/al/' . $link->short_code));
        }, 'advanced_qrcode.svg');
    }

    /**
     * بررسی مالکیت لینک
     */
    protected function authorizeOwner(AdvancedLink $link): void
    {
        if (!auth()->user()->isSuperAdmin() && $link->user_id !== auth()->id()) {
            abort(403, 'دسترسی غیرمجاز');
        }
    }
}
