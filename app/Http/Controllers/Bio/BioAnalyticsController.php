<?php

namespace App\Http\Controllers\Bio;

use App\Http\Controllers\Controller;
use App\Models\Bio\BioProfile;
use App\Models\Bio\BioVisit;
use App\Models\Bio\BioLinkClick;
use Illuminate\Support\Facades\DB;

/**
وظایف:

آمار بازدید پروفایل
آمار کلیک لینک‌ها
تفکیک بر اساس روز
لیست لینک‌های پربازدید
بدون نوشتن دیتابیس (safe)
*/

class BioAnalyticsController extends Controller
{
    public function index(BioProfile $profile)
    {
        $this->authorizeProfile($profile);

        // مجموع بازدید
        $totalVisits = BioVisit::where('profile_id', $profile->id)->count();

        // بازدید روزانه (۷ روز اخیر)
        $dailyVisits = BioVisit::where('profile_id', $profile->id)
            ->where('created_at', '>=', now()->subDays(7))
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // کلیک لینک‌ها
        $linkClicks = BioLinkClick::whereIn(
            'link_id',
            $profile->links()->pluck('id')
        )
            ->select(
                'link_id',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('link_id')
            ->get()
            ->load('link');

        return view('bio.index', compact(
            'profile',
            'totalVisits',
            'dailyVisits',
            'linkClicks'
        ));
    }

    protected function authorizeProfile(BioProfile $profile): void
    {
        if (!auth()->user()->isSuperAdmin() && $profile->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
