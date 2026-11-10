<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Setting;
use App\Models\Link;
use App\Models\Bio\BioLink;
use App\Models\Bio\BioSetting;
use App\Models\BulkQr;
use App\Models\BulkQrItem;
use App\Models\ContactQr;
use App\Models\AdvancedLink;
use App\Models\Bio\BioProfile;
use App\Observers\UserIdObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // به اشتراک گذاشتن تنظیمات در تمام ویوها
        View::composer('*', function ($view) {
            $settings = Setting::getSettings();
            $view->with('settings', $settings);
        });

        // ========== ثبت Observerها برای پر کردن خودکار user_id ==========
        Link::observe(UserIdObserver::class);
        BioLink::observe(UserIdObserver::class);
        BioSetting::observe(UserIdObserver::class);
        BulkQr::observe(UserIdObserver::class);
        BulkQrItem::observe(UserIdObserver::class);
        ContactQr::observe(UserIdObserver::class);
        AdvancedLink::observe(UserIdObserver::class);
        BioProfile::observe(UserIdObserver::class);
    }
}
