<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactQrController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\QRCodeController;
use App\Http\Controllers\BulkQrController;
use App\Http\Controllers\AdvancedLinks\AdvancedLinkController;
use App\Http\Controllers\AdvancedLinks\AdvancedLinkRedirectController;
use App\Http\Controllers\AdvancedLinks\AdvancedLinkAccessController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\Bio\BioProfileController;
use App\Http\Controllers\Bio\BioSettingsController;
use App\Http\Controllers\Bio\BioAnalyticsController;
use App\Http\Controllers\Bio\BioPublicController;

/*
|--------------------------------------------------------------------------
| صفحات عمومی
|--------------------------------------------------------------------------
*/

// تست middleware برای سوپرادمین و ادمین
//Route::get('/test-role', function () {
//    return 'شما سوپرادمین هستید! نقش شما: ' . auth()->user()->role;
//})->middleware('role:super_admin');


Route::get('/', fn() => view('landing.index'));
Route::get('/dashboard', fn() => view('dashboard.index'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Bio Public Page
|--------------------------------------------------------------------------
*/

Route::get('/b/{slug}', [BioPublicController::class, 'show'])
    ->where('slug', '[a-zA-Z0-9\-]+')
    ->name('bio.public');

Route::post('/b/{slug}/access', [BioPublicController::class, 'verifyPassword'])
    ->name('bio.public.access');

//Route::get('/bl/{code}', [BioPublicController::class, 'redirectLink'])
//    ->where('code', '.{3,50}')
//    ->name('bio.links.redirect');

Route::post('/bio/{profile}/check-custom-slug', [BioSettingsController::class, 'checkCustomSlugAvailability'])
    ->name('bio.check-custom-slug');

Route::get('/b/{slug}/content', [BioPublicController::class, 'getContent'])
    ->name('bio.public.content');
/*
|--------------------------------------------------------------------------
| پروفایل کاربر | تنظیمات - setting
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::patch('/profile/users/{user}/toggle-active', [ProfileController::class, 'toggleUserActive'])->name('profile.users.toggle-active');
    Route::patch('/profile/users/{user}/change-role', [ProfileController::class, 'changeUserRole'])->name('profile.users.change-role');

    // setting
    Route::put('/settings/update', [SettingsController::class, 'update'])->middleware(['auth', 'role:super_admin'])->name('settings.update');

    // Route دریافت نوتیفیکیشن‌ها با AJAX
    Route::get('/notifications/ajax', [ProfileController::class, 'getNotificationsAjax'])->middleware(['auth', 'role:super_admin'])->name('notifications.ajax');
});


/*
|--------------------------------------------------------------------------
| لینک کوتاه معمولی (ساده)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/links', [LinkController::class, 'index'])->name('links.index');
    Route::post('/shorten', [LinkController::class, 'store'])->name('links.store');
    Route::get('/qr/{id}', [LinkController::class, 'qr'])->name('links.qr');
});

Route::get('/l/{code}', [LinkController::class, 'show'])
    ->where('code', '.{3,50}')
    ->name('links.show');

/*
|--------------------------------------------------------------------------
| QR Code ساز عمومی
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/qrcode', [QRCodeController::class, 'index'])->name('qrcode.index');
    Route::post('/qrcode/generate', [QRCodeController::class, 'generate'])->name('qrcode.generate');
    Route::get('/qrcode/img', [QRCodeController::class, 'image'])->name('qrcode.image');
    Route::get('/qrcode/download', [QRCodeController::class, 'download'])->name('qrcode.download');
});

/*
|--------------------------------------------------------------------------
| QR مخاطب (vCard)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('contact-qrs')
    ->name('contact-qrs.')
    ->group(function () {
        Route::get('/', [ContactQrController::class, 'index'])->name('index');
        Route::get('/create', [ContactQrController::class, 'create'])->name('create');
        Route::post('/', [ContactQrController::class, 'store'])->name('store');
        Route::get('/{contact_qr}', [ContactQrController::class, 'show'])->name('show');
        Route::get('/{contact_qr}/download', [ContactQrController::class, 'download'])->name('download');
        Route::get('/{contact_qr}/image', [ContactQrController::class, 'image'])->name('image');
    });

/*
|--------------------------------------------------------------------------
| QR گروهی (Bulk)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('bulk-qrs')
    ->name('bulk-qrs.')
    ->group(function () {
        Route::get('/', [BulkQrController::class, 'index'])->name('index');
        Route::get('/create', [BulkQrController::class, 'create'])->name('create');
        Route::post('/', [BulkQrController::class, 'store'])->name('store');
        Route::get('/{bulk_qr}', [BulkQrController::class, 'show'])->name('show');
        Route::get('/{bulk_qr}/download-zip', [BulkQrController::class, 'downloadZip'])->name('downloadZip');
    });

Route::get('/bulk-qrs/item/{item}/download', [BulkQrController::class, 'downloadItem'])
    ->name('bulk-qrs.itemDownload');

/*
|--------------------------------------------------------------------------
| لینک کوتاه پیشرفته (رمزدار + زمان‌دار)
|--------------------------------------------------------------------------
|
| مسیرها با prefix advanced-links محافظت‌شده‌اند (نیازمند auth)
| مسیر /al/{code} برای استفاده عمومی (بدون لاگین)
|
*/

Route::middleware('auth')
    ->prefix('advanced-links')
    ->name('advanced-links.')
    ->group(function () {
        // لیست لینک‌ها
        Route::get('/', [AdvancedLinkController::class, 'index'])->name('index');

        // ساخت لینک جدید
        Route::get('/create', [AdvancedLinkController::class, 'create'])->name('create');
        Route::post('/', [AdvancedLinkController::class, 'store'])->name('store');

        // جزئیات، ویرایش، حذف
        Route::get('/{link}', [AdvancedLinkController::class, 'show'])->name('show');
        Route::get('/{link}/edit', [AdvancedLinkController::class, 'edit'])->name('edit');
        Route::patch('/{link}', [AdvancedLinkController::class, 'update'])->name('update');
        Route::delete('/{link}', [AdvancedLinkController::class, 'destroy'])->name('destroy');

        // فعال / غیرفعال کردن لینک
        Route::post('/{link}/toggle', [AdvancedLinkController::class, 'toggleActive'])->name('toggle');

        // QR اختصاصی لینک
        Route::get('/{link}/qr', [AdvancedLinkController::class, 'qr'])->name('qr');
    });

/*
|--------------------------------------------------------------------------
| Bio Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('bio')
    ->name('bio.')
    ->group(function () {

        // لیست، ساخت، حذف
        Route::get('/', [BioProfileController::class, 'index'])->name('index');
        Route::get('/create', [BioProfileController::class, 'create'])->name('create');
        Route::post('/', [BioProfileController::class, 'store'])->name('store');
        Route::delete('/{profile}', [BioProfileController::class, 'destroy'])->name('destroy');

        // ویرایش کامل
        Route::get('/{profile}/edit', [BioSettingsController::class, 'edit'])->name('edit');
        Route::patch('/{profile}', [BioSettingsController::class, 'update'])->name('update');

        // مرتب‌سازی لینک‌ها (این خط درست است)
        Route::patch('/{profile}/links/sort', [BioSettingsController::class, 'updateLinkSort'])
            ->name('links.sort');

        // آنالیتیکس
        Route::get('/{profile}/analytics', [BioAnalyticsController::class, 'index'])->name('analytics');
    });

/*
|--------------------------------------------------------------------------
| مسیرهای عمومی لینک‌های پیشرفته
|--------------------------------------------------------------------------
|
| این مسیرها نیازی به ورود ندارند.
| /al/{code} : نمایش لینک رمزدار یا هدایت به لینک اصلی
| /al/{code}/access : بررسی رمز ورودی
|
*/

Route::get('/al/{code}', [AdvancedLinkRedirectController::class, 'show'])
    ->where('code', '.{3,100}')
    ->name('advanced-links.short');

Route::post('/al/{code}/access', [AdvancedLinkAccessController::class, 'verify'])
    ->where('code', '.{3,100}')
    ->name('advanced-links.access');

/*
|--------------------------------------------------------------------------
| احراز هویت
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
