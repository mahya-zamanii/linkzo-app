<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Setting;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * نمایش صفحه پروفایل با قابلیت‌های سوپرادمین
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $users = null;
        $settings = null;
        $activityLogs = null;

        // اگر سوپرادمین است، لیست کاربران و تنظیمات و نوتیفیکیشن‌ها را هم بگیر
        if ($user->isSuperAdmin()) {
            $users = User::all();
            $settings = Setting::getSettings();
            $activityLogs = ActivityLog::with('user')->latest()->paginate(ActivityLog::PAGINATION_COUNT);
        }

        return view('profile.edit', [
            'user' => $user,
            'users' => $users,
            'settings' => $settings,
            'activityLogs' => $activityLogs,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());
        $user = $request->user();

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        ActivityLog::record('updated', $user->name, $user->id);

        return Redirect::route('profile.edit')->with('profile_status', 'اطلاعات شما با موفقیت به‌روزرسانی شد');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * فعال/غیرفعال کردن کاربر (فقط سوپرادمین)
     */
    public function toggleUserActive(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'نمی‌توانید خودتان را غیرفعال کنید.');
        }

        $user->update([
            'is_active' => !$user->is_active
        ]);

        $status = $user->is_active ? 'فعال' : 'غیرفعال';
        return back()->with('success', "وضعیت کاربر {$user->name} به {$status} تغییر کرد.");
    }

    /**
     * تغییر نقش کاربر (فقط سوپرادمین)
     */
    public function changeUserRole(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'نمی‌توانید نقش خودتان را تغییر دهید.');
        }

        $newRole = $user->role === 'admin' ? 'super_admin' : 'admin';
        $user->update(['role' => $newRole]);

        $roleName = $newRole === 'super_admin' ? 'سوپرادمین' : 'ادمین';
        return back()->with('success', "نقش کاربر {$user->name} به {$roleName} تغییر کرد.");
    }

    /**
     * دریافت نوتیفیکیشن‌ها با AJAX
     */
    public function getNotificationsAjax(Request $request)
    {
        // فقط سوپرادمین اجازه دارد
        if (!auth()->user()->isSuperAdmin()) {
            abort(403);
        }

        $activityLogs = ActivityLog::with('user')->latest()->paginate(ActivityLog::PAGINATION_COUNT);

        $colors = ['bg-light-primary', 'bg-light-secondary', 'bg-light-info', 'bg-light-success'];

        // فقط HTML بخش نوتیفیکیشن را برگردان
        $html = view('profile.partials.notifications', [
            'activityLogs' => $activityLogs,
            'colors' => $colors,
        ])->render();

        return response()->json([
            'html' => $html,
            'total' => $activityLogs->total(),
            'has_pages' => $activityLogs->hasPages(),
            'current_page' => $activityLogs->currentPage(),
            'last_page' => $activityLogs->lastPage(),
        ]);
    }
}
