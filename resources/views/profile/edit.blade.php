    @extends('layouts.master')

    @section('title', 'داشبورد')

    @section('content')
        <div class="container-fluid">
            <div class="edit-profile">
                <div class="row g-4">

                    <!-- ========== ستون سمت راست ========== -->
                    <div class="col-xl-4 col-lg-5">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-transparent border-bottom">
                                <h4 class="card-title mb-0">
                                    <i class="bx bx-user me-1-1"></i>پروفایل من
                                </h4>
                                <div class="card-options">
                                    <a class="card-options-collapse" href="#" data-bs-toggle="card-collapse">
                                        <i class="fe fe-chevron-up"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <img style="filter: brightness(100%) saturate(10%) invert(0%) sepia(40%) saturate(500%) hue-rotate(180deg);"
                                         class="img-80 rounded-circle border"
                                         src="{{ asset('assets/images/3.jpg') }}"
                                         alt="{{ $user->name }}">
                                </div>
                                <h3 class="mb-1 f-20">{{ $user->name }}</h3>
                                <p class="f-14 text-muted mb-2">{{ $user->email }}</p>

                                <!-- نشان نقش کاربر -->
                                <span class="badge {{ $user->role === 'super_admin' ? 'bg-danger' : 'bg-primary' }} mb-2">
                                    {{ $user->role === 'super_admin' ? 'سوپرادمین' : 'ادمین' }}
                                </span>

                                @include('profile.partials.delete-user-form')
                            </div>
                        </div>

                        <!-- ========== کارت نوتیفیکیشن‌ها ========== -->
                        @if($user->isSuperAdmin() && $activityLogs)
                            <div class="card shadow-sm border-0 mt-4" id="notifications-card">
                                <div class="card-header bg-transparent border-bottom py-2">
                                    <h4 class="card-title d-flex justify-content-between mb-0">
                                        <div>
                                            <i class="bx bx-bell me-1-1"></i> تاریخچه فعالیت‌ها
                                        </div>
                                        <span class="badge bg-primary ms-1" style="font-size: 12px; align-self: center;" id="notifications-total">
                                            {{ $activityLogs->total() }} اعلان
                                        </span>
                                    </h4>
                                    <div class="card-options">
                                        <a class="card-options-collapse" href="#" data-bs-toggle="card-collapse">
                                            <i class="fe fe-chevron-up"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body p-0" id="notifications-content">
                                    <!-- محتوای نوتیفیکیشن‌ها توسط AJAX بارگذاری می‌شود -->
                                    @include('profile.partials.notifications', [
                                        'activityLogs' => $activityLogs,
                                        'colors' => ['bg-light-primary', 'bg-light-secondary', 'bg-light-info', 'bg-light-success']
                                    ])
                                </div>
                            </div>
                        @endif

                    </div>

                    <!-- ========== ستون سمت چپ ========== -->
                    <div class="col-xl-8 col-lg-7">

                        <!-- بخش 1: ویرایش اطلاعات شخصی -->
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-transparent border-bottom">
                                <h4 class="card-title mb-0">
                                    <i class="bx bx-edit me-1-1"></i>ویرایش اطلاعات
                                </h4>
                                <div class="card-options">
                                    <a class="card-options-collapse" href="#" data-bs-toggle="card-collapse">
                                        <i class="fe fe-chevron-up"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">

                                <!-- پیام مخصوص ویرایش اطلاعات -->
                                @if(session('profile_status'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <i class="bx bx-check-circle me-1"></i>
                                        {{ session('profile_status') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="bx bx-error-circle me-1"></i>
                                        @foreach($errors->all() as $error)
                                            <div>{{ $error }}</div>
                                        @endforeach
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                @include('profile.partials.update-profile-information-form')
                            </div>
                        </div>

                        <!-- بخش 2: تغییر رمز عبور -->
                        <div class="card shadow-sm border-0 mt-4">
                            <div class="card-header bg-transparent border-bottom">
                                <h4 class="card-title mb-0">
                                    <i class="bx bx-key me-1-1"></i>تغییر رمز عبور
                                </h4>
                                <div class="card-options">
                                    <a class="card-options-collapse" href="#" data-bs-toggle="card-collapse">
                                        <i class="fe fe-chevron-up"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">

                                <!-- پیام مخصوص تغییر رمز عبور -->
                                @if(session('password_status'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <i class="bx bx-check-circle me-1"></i>
                                        {{ session('password_status') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if($errors->updatePassword->any())
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="bx bx-error-circle me-1"></i>
                                        @foreach($errors->updatePassword->all() as $error)
                                            <div>{{ $error }}</div>
                                        @endforeach
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                @include('profile.partials.update-password-form')
                            </div>
                        </div>

                        <!-- ========== بخش‌های مخصوص سوپرادمین ========== -->
                        @if($user->isSuperAdmin())

                            <!-- بخش 3: لیست کاربران -->
                            <div class="card shadow-sm border-0 mt-4">
                                <div class="card-header bg-transparent border-bottom">
                                    <h4 class="card-title mb-0">
                                        <i class="bx bx-group me-1-1"></i> مدیریت کاربران
                                    </h4>
                                    <div class="card-options">
                                        <a class="card-options-collapse" href="#" data-bs-toggle="card-collapse">
                                            <i class="fe fe-chevron-up"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body p-4">
                                    <div class="table-responsive">

                                        <!-- نمایش پیام‌ها -->
                                        @if(session('success'))
                                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                                {{ session('success') }}
                                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                            </div>
                                        @endif
                                        @if(session('error'))
                                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                {{ session('error') }}
                                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                            </div>
                                        @endif

                                        <table class="table table-hover align-middle">
                                            <thead class="table-light rounded-3">
                                            <tr>
                                                <th class="rounded-start">#</th>
                                                <th>کاربر</th>
                                                <th>نقش</th>
                                                <th>وضعیت</th>
                                                <th>تاریخچه ورود</th>
                                                <th class="rounded-end">عملیات</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($users as $index => $targetUser)
                                                <tr>
                                                    <td><span class="fw-bold">{{ $index + 1 }}</span></td>
                                                    <td>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <div class="avatar-sm">
                                                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                                    <i class="bx bx-user fs-4 text-primary"></i>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <div class="fw-bold">{{ $targetUser->name }}</div>
                                                                <small class="text-muted">{{ $targetUser->email }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                    <span class="badge {{ $targetUser->role === 'super_admin' ? 'bg-gradient-danger' : 'bg-gradient-primary' }} px-3 py-2 rounded-pill"
                                                          style="background: {{ $targetUser->role === 'super_admin' ? 'linear-gradient(135deg, #dc3545, #c82333)' : 'linear-gradient(135deg, #1e2f65, #2a3f7e)' }};">
                                                        <i class="bx {{ $targetUser->role === 'super_admin' ? 'bx-crown' : 'bx-shield-alt' }} me-1-1"></i>
                                                        {{ $targetUser->role === 'super_admin' ? 'سوپرادمین' : 'ادمین' }}
                                                    </span>
                                                    </td>
                                                    <td>
                                                        @if($targetUser->is_active)
                                                            <span class="badge bg-success bg-gradient px-3 py-2 rounded-pill">
                                                            <i class="bx bx-check-circle me-1-1"></i>فعال
                                                        </span>
                                                        @else
                                                            <span class="badge bg-secondary bg-gradient px-3 py-2 rounded-pill">
                                                            <i class="bx bx-block me-1-1"></i>غیرفعال
                                                        </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @php
                                                            $logins = $targetUser->last_logins ?? [];
                                                        @endphp
                                                        @if(count($logins) > 0)
                                                            <div style="white-space: nowrap;">
                                                                <button type="button" class="btn btn-sm btn-outline-info rounded-pill"
                                                                        data-bs-toggle="collapse"
                                                                        data-bs-target="#loginHistory{{ $targetUser->id }}">
                                                                    <i class="bx bx-history me-1-1"></i>
                                                                    {{ count($logins) }} ورود آخر
                                                                </button>
                                                                <div class="collapse mt-3" id="loginHistory{{ $targetUser->id }}">
                                                                    <div class="card card-body bg-light rounded-3 p-3" style="white-space: normal;">
                                                                        <div class="timeline">
                                                                            @foreach($logins as $loginTime)
                                                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                                                    <i class="bx bx-log-in-circle text-primary"></i>
                                                                                    <small class="text-muted">
                                                                                        {{ \Morilog\Jalali\Jalalian::fromDateTime($loginTime)->format('Y/m/d H:i:s') }}
                                                                                    </small>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <span class="text-muted small" style="white-space: nowrap;">
                                                                <i class="bx bx-info-circle me-1-1"></i>ورودی ثبت نشده
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td style="white-space: nowrap;">
                                                        @if($targetUser->id !== auth()->id())
                                                            <div class="btn-group gap-2" style="flex-wrap: nowrap;">
                                                                <div class="d-flex flex-column align-items-start" style="white-space: nowrap;">
                                                                    <form action="{{ route('profile.users.toggle-active', $targetUser) }}"
                                                                          method="POST" class="d-inline">
                                                                        @csrf
                                                                        @method('PATCH')
                                                                        <button type="submit" class="btn {{ $targetUser->is_active ? 'btn-outline-warning' : 'btn-outline-success' }} btn-sm rounded-pill"
                                                                                title="{{ $targetUser->is_active ? 'غیرفعال کردن کاربر' : 'فعال کردن کاربر' }}">
                                                                            <i class="bx me-1-1 {{ $targetUser->is_active ? 'bx-block' : 'bx-check-circle' }}"></i>
                                                                            <span>{{ $targetUser->is_active ? 'غیرفعال' : 'فعال' }}</span>
                                                                        </button>
                                                                    </form>
                                                                    <small class="text-muted mt-1" style="font-size: 0.7rem; font-weight: bold; white-space: nowrap;">
                                                                        {{ $targetUser->is_active ? 'غیرفعال کردن دسترسی' : 'فعال کردن دسترسی' }}
                                                                    </small>
                                                                </div>

                                                                <div class="d-flex flex-column align-items-start" style="white-space: nowrap;">
                                                                    <form action="{{ route('profile.users.change-role', $targetUser) }}"
                                                                          method="POST" class="d-inline">
                                                                        @csrf
                                                                        @method('PATCH')
                                                                        <button type="submit" class="btn btn-outline-secondary btn-sm rounded-pill"
                                                                                title="تغییر نقش کاربر">
                                                                            <i class="bx {{ $targetUser->role === 'super_admin' ? 'bx-shield-alt' : 'bx-crown' }} me-1-1"></i>
                                                                            <span class="me-1-1">تغییر نقش</span>
                                                                        </button>
                                                                    </form>
                                                                    <small class="text-muted mt-1" style="font-size: 0.7rem; font-weight: bold; white-space: nowrap;">
                                                                        تغییر به {{ $targetUser->role === 'admin' ? 'سوپرادمین' : 'ادمین' }}
                                                                    </small>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <span class="badge bg-light text-muted rounded-pill px-3 py-2" style="font-size: 0.7rem; font-weight: bold; white-space: nowrap;">
                                                                <i class="bx bx-user-check me-1-1" style="font-size: 15px"></i>خود شما
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- بخش 4: تنظیمات سایت -->
                            <div class="card shadow-sm border-0 mt-4">
                                <div class="card-header bg-transparent border-bottom">
                                    <h4 class="card-title mb-0">
                                        <i class="bx bx-slider me-1"></i> تنظیمات سایت
                                    </h4>
                                    <div class="card-options">
                                        <a class="card-options-collapse" href="#" data-bs-toggle="card-collapse">
                                            <i class="fe fe-chevron-up"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body">

                                    <!-- پیام موفقیت -->
                                    @if(session('settings_success'))
                                        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                                            <i class="bx bx-check-circle me-1" style="vertical-align: middle"></i>
                                            {{ session('settings_success') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    @endif

                                    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" id="settingsForm">
                                        @csrf
                                        @method('PUT')

                                        <div class="row">
                                            <!-- عنوان سایت -->
                                            <div class="col-12 mb-3">
                                                <label for="site_title" class="form-label">عنوان سایت</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="bx bx-globe"></i></span>
                                                    <input type="text"
                                                           class="form-control @error('site_title') is-invalid @enderror"
                                                           id="site_title"
                                                           name="site_title"
                                                           value="{{ old('site_title', $settings->site_title ?? 'Link Shortener') }}"
                                                           required>
                                                </div>
                                                @error('site_title')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- لوگو -->
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">لوگوی سایت</label>
                                                <div class="border rounded p-3 text-center bg-light" style="min-height: 200px;">
                                                    <div class="logo-preview-area">
                                                        @if($settings && $settings->logo_path)
                                                            <img src="{{ asset($settings->logo_path) }}"
                                                                 alt="Logo"
                                                                 class="logo-preview-img"
                                                                 style="max-height: 80px; max-width: 100%; object-fit: contain;">
                                                            <p class="text-muted small mt-2">لوگوی فعلی</p>
                                                        @else
                                                            <div class="logo-placeholder">
                                                                <i class="bx bx-image fs-1 text-muted"></i>
                                                                <p class="text-muted small mt-2">لوگویی تنظیم نشده است</p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="logo" class="form-label">آپلود لوگوی جدید</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="bx bx-upload"></i></span>
                                                    <input type="file"
                                                           class="form-control @error('logo') is-invalid @enderror"
                                                           id="logo"
                                                           name="logo"
                                                           accept="image/png,image/jpg,image/jpeg,image/svg"
                                                           onchange="previewLogo(this)">
                                                </div>
                                                <small class="text-muted">فرمت‌های مجاز: PNG, JPG, JPEG, SVG (حداکثر 2MB)</small>
                                                @error('logo')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- فاوآیکون -->
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">فاوآیکون سایت</label>
                                                <div class="border rounded p-3 text-center bg-light" style="min-height: 200px;">
                                                    <div class="favicon-preview-area">
                                                        @if($settings && $settings->favicon_path)
                                                            <img src="{{ asset($settings->favicon_path) }}"
                                                                 alt="Favicon"
                                                                 class="favicon-preview-img"
                                                                 style="width: 48px; height: 48px; object-fit: contain;">
                                                            <p class="text-muted small mt-2">فاوآیکون فعلی</p>
                                                        @else
                                                            <div class="favicon-placeholder">
                                                                <i class="bx bx-image-alt fs-1 text-muted"></i>
                                                                <p class="text-muted small mt-2">فاوآیکونی تنظیم نشده است</p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="favicon" class="form-label">آپلود فاوآیکون جدید</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="bx bx-upload"></i></span>
                                                    <input type="file"
                                                           class="form-control @error('favicon') is-invalid @enderror"
                                                           id="favicon"
                                                           name="favicon"
                                                           accept="image/png,image/ico,image/jpg,image/jpeg"
                                                           onchange="previewFavicon(this)">
                                                </div>
                                                <small class="text-muted">فرمت‌های مجاز: PNG, ICO, JPG, JPEG (حداکثر 1MB)</small>
                                                @error('favicon')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end mt-3">
                                            <button disabled type="submit" class="btn btn-primary btn-sm">
                                                <i class="bx bx-save me-1"></i>
                                                ذخیره تنظیمات
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        @endif
                        <!-- ========== پایان بخش مخصوص سوپرادمین ========== -->

                    </div>
                </div>
            </div>
        </div>
    @endsection

    @push('style')
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-primary, .btn-danger, .btn-secondary {
            transition: background-color 0.3s ease;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .btn-group .btn {
            margin: 0 2px;
        }
        .collapse ul {
            max-height: 150px;
            overflow-y: auto;
        }

        .me-1-1 {
            margin-left: 0.25rem !important;
            vertical-align: middle;
        }

        .display-middle {
            display: inline-flex;
            vertical-align: middle;
        }
        .border-bottom {
            border-bottom: 3px solid #1e2f65 !important;
        }
    </style>
    @endpush

    @push('scripts')
    <script>
    /*
    |--------------------------------------------------------------------------
    | نمایش عکس آپلود شده بخش تنظیمات
    |--------------------------------------------------------------------------
    */
    // تابع پیش‌نمایش لوگو
    function previewLogo(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                var previewArea = document.querySelector('.logo-preview-area');
                if (previewArea) {
                    // پاک کردن محتوای قبلی
                    previewArea.innerHTML = '';
                    // ایجاد تصویر جدید
                    previewArea.innerHTML = `
                                            <img src="${e.target.result}"
                                                 alt="Logo Preview"
                                                 style="max-height: 80px; max-width: 100%; object-fit: contain;">
                                            <p class="text-success small mt-2">✅ لوگوی جدید انتخاب شد</p>
                                        `;
                }
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    // تابع پیش‌نمایش فاوآیکون
    function previewFavicon(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                var previewArea = document.querySelector('.favicon-preview-area');
                if (previewArea) {
                    // پاک کردن محتوای قبلی
                    previewArea.innerHTML = '';
                    // ایجاد تصویر جدید
                    previewArea.innerHTML = `
                                            <img src="${e.target.result}"
                                                 alt="Favicon Preview"
                                                 style="width: 48px; height: 48px; object-fit: contain;">
                                            <p class="text-success small mt-2">✅ فاوآیکون جدید انتخاب شد</p>
                                        `;
                }
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | بارگذاری نوتیفکیشن با AJAX بخش تاریخچه فعالیت‌ها
    |--------------------------------------------------------------------------
    */
    $(document).ready(function() {
        // تابع بارگذاری صفحه با AJAX
        function loadNotificationsPage(page) {
            // نمایش انیمیشن لودینگ
            $('#notifications-content').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">در حال بارگذاری...</span>
                </div>
                <p class="text-muted small mt-2">در حال بارگذاری...</p>
            </div>
        `);

            $.ajax({
                url: '{{ route("notifications.ajax") }}',
                type: 'GET',
                data: {
                    page: page
                },
                success: function(response) {
                    // بروزرسانی محتوا
                    $('#notifications-content').html(response.html);

                    // بروزرسانی تعداد کل (اگر در هدر نیاز بود)
                    if ($('#notifications-total').length) {
                        $('#notifications-total').text(response.total + ' اعلان');
                    }

                    // اسکرول به بالای کارت (اختیاری)
                    $('html, body').animate({
                        scrollTop: $('#notifications-card').offset().top - 80
                    }, 300);
                },
                error: function(xhr) {
                    console.log('خطا در بارگذاری: ' + xhr.statusText);
                    $('#notifications-content').html(`
                    <div class="text-center py-4 text-danger">
                        <i class="bx bx-error-circle fs-4"></i>
                        <p class="small mt-1 mb-0">خطا در بارگذاری اطلاعات</p>
                    </div>
                `);
                }
            });
        }

        // رویداد کلیک روی لینک‌های صفحه‌بندی (با event delegation)
        $(document).on('click', '.ajax-page-link', function(e) {
            e.preventDefault();
            var page = $(this).data('page');
            if (page) {
                loadNotificationsPage(page);
            }
        });
    });
    </script>
    @endpush
