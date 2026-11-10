<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;

class DashboardController extends Controller
{
    public function index()
    {
        // ثبت لاگ برای دسترسی به داشبورد
        ActivityLog::record('accessed', 'Dashboard', 'index');

        // آمار ۷ روز گذشته
        $stats = [];
        $labels = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Visit::whereDate('created_at', $date->toDateString())->count();

            $labels[] = Jalalian::fromCarbon($date)->format('d M');
            $stats[] = $count;
        }

        return view('dashboard.index', [
            'labels' => $labels,
            'stats'  => $stats,
        ]);
    }
    public function Dashboard()
    {
        return view('dashboard');
    }
}
