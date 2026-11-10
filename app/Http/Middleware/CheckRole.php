<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. چک کن آیا کاربر لاگین کرده است؟
        if (!Auth::check()) {
            // اگر لاگین نکرده بود، ببر به صفحه لاگین
            return redirect()->route('login');
        }

        // 2. نقش کاربر فعلی را بگیر
        $userRole = Auth::user()->role;

        // 3. چک کن آیا نقش کاربر در لیست نقش‌های مجاز هست؟
        if (in_array($userRole, $roles)) {
            // اگر مجاز بود، اجازه بده به ادامه مسیر (کنترلر)
            return $next($request);
        }

        // 4. اگر مجاز نبود، خطای 403 (دسترسی غیرمجاز) نشان بده
        abort(403, 'شما دسترسی لازم برای مشاهده این صفحه را ندارید.');
    }
}
