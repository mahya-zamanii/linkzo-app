@extends('layouts.master')
@section('title', 'ویرایش Bio - ' . ($profile->title ?? 'بدون عنوان'))

@push('style')
<style>
    :root {
        --primary: #6366f1;
        --primary-dark: #4f46e5;
        --primary-light: #818cf8;
        --success: #22c55e;
        --gray-200: #e5e7eb;
        --gray-300: #d1d5db;
        --muted: #6b7280;
    }

    body { background: #f8fafc; }

    .card-main {
        border: none;
        border-radius: 1.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        overflow: hidden;
        background: rgba(255,255,255,0.92);
        backdrop-filter: blur(8px);
    }

    .step-circle {
        width: 2.75rem;
        height: 2.75rem;
        border-radius: 9999px;
        background: white;
        color: var(--primary);
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: all 0.3s;
    }

    .step.active .step-circle {
        background: var(--primary);
        color: white;
        transform: scale(1.1);
        box-shadow: 0 0 0 5px rgba(99,102,241,0.25);
    }

    .btn-pill-soft {
        display: flex;
        align-items: center;
        border-radius: 9999px;
        padding: 0.5rem 1.5rem;
        font-weight: 500;
        font-size: 0.95rem;
        transition: all 0.25s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    .btn-pill-soft:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    }

    .btn-primary.btn-pill-soft {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        border: none;
        color: white;
    }

    .btn-outline-secondary.btn-pill-soft {
        border: 1px solid #caced3;
        color: #64748b;
        background: white;
    }

    .btn-outline-secondary.btn-pill-soft:hover {
        background: #64748b !important;
        color: white !important;
        border-color: #64748b !important;
    }

    .btn-success.btn-pill-soft {
        background: linear-gradient(135deg, var(--success) 0%, #16a34a 100%);
        border: none;
        color: white;
    }

    .upload-area {
        cursor: pointer;
        border: 2px dashed var(--gray-300);
        border-radius: 1rem;
        padding: 2rem 1rem;
        text-align: center;
        min-height: 160px;
        background: rgba(243,244,246,0.5);
        transition: all 0.3s ease;
    }

    .upload-area:hover {
        border-color: var(--primary-light);
        background: rgba(99,102,241,0.04);
    }

    .upload-area.has-preview {
        border-style: solid;
        border-color: var(--primary-light);
        background: white;
        padding: 1rem;
    }

    .upload-area .icon-placeholder {
        font-size: 3.5rem;
        color: #9ca3af;
        margin-bottom: 1rem;
    }

    .preview-img {
        max-width: 100%;
        max-height: 180px;
        border-radius: 0.75rem;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    }

    .link-row, .block-row {
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: 1rem;
        padding: 1.25rem;
        margin: 1rem 0;
        transition: all 0.25s;
    }

    .link-row:hover, .block-row:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .form-control, .form-select {
        border-radius: 0.75rem;
        border: 1px solid var(--gray-300);
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.25rem rgba(99,102,241,0.15);
    }

    /* ─── استایل اختصاصی برای فیلد آدرس سفارشی ─────────────────────────────── */

    .custom-slug-group {
        position: relative;
    }

    .custom-slug-group .input-group-text {
        background: white;
        border: 1px solid var(--gray-300);
        border-right: none;
        color: #6b7280;
        font-weight: 500;
        padding: 0 1.25rem;
        border-radius: 0.75rem 0 0 0.75rem;
        transition: border-color 0.2s ease;
    }

    .custom-slug-group .form-control {
        border: 1px solid var(--gray-300);
        border-left: 2px dashed #888;
        border-radius: 0 0.75rem 0.75rem 0;
        padding: 0.75rem 1rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .custom-slug-group .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.15);
        z-index: 3;
    }

    .custom-slug-group .btn-check-slug {
        border: 1px solid var(--gray-300);
        /*border-left: none;*/
        background: white;
        color: var(--success);
        font-weight: 500;
        padding: 0 1.5rem;
        border-radius: 0 0.75rem 0.75rem 0;
        transition: all 0.25s ease;
    }

    .custom-slug-group .btn-check-slug:hover,
    .custom-slug-group .btn-check-slug:focus {
        background: var(--success);
        color: white;
        border-color: var(--success);
        box-shadow: none;
    }

    /* وقتی آدرس آزاد است → سبز پررنگ */
    .custom-slug-group.available .btn-check-slug {
        background: var(--success) !important;
        color: white !important;
        border-color: var(--success) !important;
    }

    /* وقتی گرفته شده → قرمز ملایم */
    .custom-slug-group.taken .btn-check-slug {
        background: #ef4444 !important;
        color: white !important;
        border-color: #ef4444 !important;
    }

    /* فیدبک */
    #custom-slug-feedback {
        font-weight: 500;
        font-size: 0.95rem;
        transition: color 0.3s ease;
    }

    #custom-slug-feedback .text-success {
        color: var(--success) !important;
    }

    #custom-slug-feedback .text-danger {
        color: #ef4444 !important;
    }

    /* وقتی خطا از سمت سرور می‌آید */
    .custom-slug-group.is-invalid .form-control,
    .custom-slug-group.is-invalid .input-group-text,
    .custom-slug-group.is-invalid .btn-check-slug {
        border-color: #dc3545;
    }

    .custom-slug-group.is-invalid .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
    }

    .preset-radius {
        width: 70px;
        min-height: 70px;
        transition: all 0.2s ease;
    }

    .preset-radius:hover {
        background-color: rgba(99, 98, 231, 0.1) !important;
        border-color: #6362e7 !important;
    }

    .preset-radius.active {
        background-color: rgba(99, 98, 231, 0.15) !important;
        border: 1px solid #6362e7 !important;
        transform: translateY(-1px);
    }

    .preset-radius div > div {
        transition: all 0.2s ease;
    }

    #selected_value_display {
        color: #6362e7;
        background: rgba(99, 98, 231, 0.1);
        padding: 2px 8px;
        border-radius: 4px;
        font-family: monospace;
        font-size: 0.85em;
    }
</style>
@endpush

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">

                <div class="card shadow-sm border-0 rounded-4 glass-card backdrop-blur">
                    <div class="card-header card-header-gradient d-flex align-items-center">
                        <i data-feather="edit-3" class="me-2 icon-20"></i>
                        <h5 class="mb-0 fw-bold">ویرایش Bio: {{ $profile->title }}</h5>
                    </div>

                    <div class="card-body p-4 p-md-5">

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show form-control mb-5" role="alert">
                                <i data-feather="alert-triangle" class="me-2" style="width:24px; height:24px;"></i>
                                <strong style="margin: 5px 35px;">خطا در اطلاعات وارد شده!</strong>
                                <ul class="mb-0 mt-2 list-unstyled">
                                    @foreach ($errors->all() as $error)
                                        <li class="py-1">• {{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('bio.update', $profile) }}" enctype="multipart/form-data" id="bioEditForm">
                            @csrf
                            @method('PATCH')

                            <!-- Progress Bar -->
                            <div class="d-flex align-items-center mb-5 px-2 px-md-4">
                                <div class="text-center step active">
                                    <div class="step-circle">۱</div>
                                    <small class="d-block mt-2 fw-medium text-muted">اطلاعات اصلی</small>
                                </div>
                                <div class="flex-grow-1 mx-3 mx-md-5">
                                    <div class="progress" style="height:10px;">
                                        <div class="progress-bar bg-primary" id="progress1" style="width:0%;"></div>
                                    </div>
                                </div>

                                <div class="text-center step">
                                    <div class="step-circle">۲</div>
                                    <small class="d-block mt-2 fw-medium text-muted">لینک‌ها</small>
                                </div>
                                <div class="flex-grow-1 mx-3 mx-md-5">
                                    <div class="progress" style="height:10px;">
                                        <div class="progress-bar bg-primary" id="progress2" style="width:0%;"></div>
                                    </div>
                                </div>

                                <div class="text-center step">
                                    <div class="step-circle">۳</div>
                                    <small class="d-block mt-2 fw-medium text-muted">ظاهر & SEO</small>
                                </div>
                                <div class="flex-grow-1 mx-3 mx-md-5">
                                    <div class="progress" style="height:10px;">
                                        <div class="progress-bar bg-primary" id="progress3" style="width:0%;"></div>
                                    </div>
                                </div>

                                <div class="text-center step">
                                    <div class="step-circle">۴</div>
                                    <small class="d-block mt-2 fw-medium text-muted">چیدمان صفحه</small>
                                </div>
                            </div>

                            <!-- مرحله ۱ – اطلاعات اصلی -->
                            <fieldset class="step-1">
                                <h5 class="mb-4 fw-bold text-center text-dark">
                                    <i data-feather="user" class="me-2"></i> اطلاعات اصلی
                                </h5>

                                <div class="row mb-4 g-3">
                                    <div class="col-md-7">
                                        <label class="form-label fw-semibold">عنوان Bio <span class="text-danger">*</span></label>
                                        <input type="text"
                                               name="title"
                                               class="form-control form-control-lg @error('title') is-invalid @enderror"
                                               value="{{ old('title', $profile->title ?? '') }}"
                                               placeholder="مثال: محمد | برنامه‌نویس"
                                               required>
                                        @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-5">
                                        <label class="form-label fw-semibold">شماره تماس</label>
                                        <div class="input-group input-group-lg">
                                            <input type="tel"
                                                   name="phone"
                                                   class="form-control @error('phone') is-invalid @enderror"
                                                   value="{{ old('phone', $profile->phone ?? '') }}"
                                                   placeholder="+98 | 09 ..."
                                                   dir="ltr" style="border-top-right-radius: 0.75rem; border-bottom-right-radius: 0.75rem;">
                                            <span class="input-group-text" style="border-top-left-radius: 0.75rem; border-bottom-left-radius: 0.75rem;">📞</span>
                                        </div>
                                        @error('phone')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">توضیح کوتاه (اختیاری)</label>
                                    <textarea name="description" class="form-control" rows="3" placeholder="درباره خودت بنویس...">{{ old('description', $profile->description) }}</textarea>
                                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-4 custom-slug-group" id="customSlugWrapper">
                                    <label class="form-label fw-semibold d-flex align-items-center gap-2">
                                        آدرس سفارشی
                                        <span class="badge bg-success-subtle text-success px-2 py-1 fs-6">
                                            اختیاری
                                        </span>
                                    </label>

                                    <div class="input-group input-group-lg has-validation">
                                        <input style="border-top-right-radius: 0.75rem; border-bottom-right-radius: 0.75rem; direction: ltr"
                                            type="text"
                                            name="custom_slug"
                                            id="custom_slug"
                                            class="form-control"
                                            autocomplete="off"
                                            value="{{ old('custom_slug', $profile->custom_slug ?? '') }}"
                                            placeholder="mahya-zamani   یا   bio-mahyaF   یا   mypage2025 : مثلاً"
                                            pattern="[a-z0-9\-_]{3,100}"
                                            title="فقط حروف کوچک انگلیسی، عدد، خط تیره و آندرلاین (حداقل ۳ کاراکتر)">

                                        <span style="border-top-left-radius: 0; border-bottom-left-radius: 0; direction: ltr" class="input-group-text">
                                            https://yourdomain.com/b/
                                        </span>

                                        <button style="border-top-left-radius: 0.75rem; border-bottom-left-radius: 0.75rem;" class="btn btn-check-slug" type="button" id="checkSlugBtn">
                                            بررسی کن
                                        </button>
                                    </div>

                                    <div id="custom-slug-feedback" class="form-text fw-medium"></div>

                                    @error('custom_slug')
                                    <div class="invalid-feedback d-block fw-medium mt-1">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold d-block">وضعیت انتشار</label>
                                    <div class="d-flex gap-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="status" id="status-draft" value="draft" {{ old('status', $profile->status) == 'draft' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="status-draft">پیش‌نویس</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="status" id="status-published" value="published" {{ old('status', $profile->status) == 'published' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="status-published">منتشر شده</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold d-block">آواتار / عکس پروفایل</label>
                                    <div class="upload-area @if($profile->avatar) has-preview @endif" id="avatarArea">
                                        <input type="file" name="avatar" id="avatarInput" class="d-none" accept="image/*">

                                        <div id="avatarPlaceholder" class="text-center {{ $profile->avatar ? 'd-none' : '' }}">
                                            <i data-feather="upload" class="icon-placeholder"></i>
                                            <div class="mt-2 fw-medium">کلیک برای تغییر / آپلود آواتار</div>
                                            <small class="text-muted">png, jpg, webp – حداکثر ۴ مگابایت</small>
                                        </div>

                                        <div id="avatarPreview" class="text-center {{ $profile->avatar ? '' : 'd-none' }}">
                                            @if($profile->avatar)
                                                <img src="{{ asset('assets/images/bio/' . $profile->avatar) }}" class="preview-img" alt="آواتار فعلی">
                                            @endif
                                        </div>
                                    </div>
                                    @error('avatar') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-5 gap-3 flex-wrap">
                                    <button class="btn"></button>

                                    <button type="submit" class="btn btn-success btn-pill-soft btn-lg">
                                        <i data-feather="save" class="me-2"></i> ذخیره تمام تغییرات
                                    </button>
                                    <button type="button" class="btn btn-primary btn-pill-soft btn-lg btn-next">
                                        بعدی <i data-feather="arrow-left" class="ms-2 rotate-180"></i>
                                    </button>
                                </div>
                            </fieldset>

                            <!-- مرحله ۲ – لینک‌ها -->
                            <fieldset class="step-2 d-none">
                                <h5 class="mb-4 fw-bold text-center text-dark">
                                    <i data-feather="link" class="me-2"></i> مدیریت لینک‌ها
                                </h5>

                                <div id="links-container" class="mb-4">
                                    @foreach($links as $link)
                                        <div class="row g-3 align-items-end">
                                            <input type="hidden" name="links[{{ $link->id }}][id]" value="{{ $link->id }}">

                                            <!-- مثلاً در ابتدای ردیف لینک -->
                                            <div class="col-md-1 text-center mt-4 mb-1">
                                                @if($link->icon)
                                                    <img src="{{ asset('assets/images/icons/' . $link->icon) }}" alt="icon" width="32" height="32" class="rounded">
                                                @else
                                                    <i data-feather="link" class="text-muted"></i>
                                                @endif
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">عنوان لینک</label>
                                                <input type="text" name="links[{{ $link->id }}][title]" class="form-control"
                                                       value="{{ old("links.{$link->id}.title", $link->title) }}" required>
                                            </div>

                                            <div class="col-md-5">
                                                <label class="form-label fw-semibold">آدرس لینک</label>
                                                <div class="input-group">
                                                    <input type="text"
                                                           name="links[{{ $link->id }}][url]"
                                                           class="form-control"
                                                           value="{{ old("links.{$link->id}.url", $link->url ? preg_replace('#^https?://#i', '', $link->url) : '') }}"
                                                           placeholder="مثال: t.me/username   یا   instagram.com/yourpage"
                                                           required
                                                           style="border-radius: 0 0.75rem 0.75rem 0; direction: ltr">

                                                    <span class="input-group-text bg-light text-muted fw-medium px-3"
                                                          style="border-radius: 0.75rem 0 0 0.75rem; user-select: none; direction: ltr">
                                                        https://
                                                    </span>
                                                </div>
                                                <!-- پیش‌نمایش اختیاری (اگر هنوز می‌خواهی) -->
                                                <small class="form-text text-muted mt-1 preview-url" style="display: none;">
                                                    نمایش نهایی: <span class="text-primary">https://</span><span class="url-part"></span>
                                                </small>
                                            </div>

                                            <div class="col-md-1 d-flex align-items-center justify-content-center">
                                                <div class="form-check form-switch mt-4">
                                                    <input class="form-check-input" type="checkbox" name="links[{{ $link->id }}][is_active]" id="is_active_{{ $link->id }}" value="1"
                                                        {{ old("links.{$link->id}.is_active", $link->is_active) ? 'checked' : '' }}>
                                                    <label class="form-check-label ms-1" for="is_active_{{ $link->id }}">
                                                        فعال
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="col-md-1">
                                                <button style="padding: .375rem .75rem; !important;"  type="button" class="btn btn-outline-danger w-100 remove-link mt-4">
                                                    <i data-feather="trash-2"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <button type="button" class="btn btn-outline-primary btn-pill-soft btn-lg w-100 mb-4" id="add-link-btn">
                                    <i data-feather="plus" class="me-2"></i> لینک جدید اضافه کن
                                </button>

                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary btn-pill-soft btn-lg btn-previous">
                                        <i data-feather="arrow-right" class="me-2 rotate-180"></i> قبلی
                                    </button>

                                    <button type="submit" class="btn btn-success btn-pill-soft btn-lg">
                                        <i data-feather="save" class="me-2"></i> ذخیره تمام تغییرات
                                    </button>

                                    <button type="button" class="btn btn-primary btn-pill-soft btn-lg btn-next">
                                        بعدی <i data-feather="arrow-left" class="ms-2 rotate-180"></i>
                                    </button>
                                </div>
                            </fieldset>

                            <!-- مرحله ۳ – ظاهر و تنظیمات پیشرفته -->
                            <fieldset class="step-4 d-none">
                                <h5 class="mb-4 fw-bold text-center text-dark">
                                    <i data-feather="palette" class="me-2"></i> ظاهر، رنگ‌ها، فونت و SEO
                                </h5>

                                <div class="row g-4">
                                    <!-- رنگ‌ها (۴ تا) -->
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">رنگ پس‌زمینه</label>
                                        <input type="color" name="background_color" class="form-control form-control-color w-100 h-50px" value="{{ old('background_color', $settings->background_color ?? '#f8f9fa') }}">
                                        <small class="d-block text-warning mt-1">اگر تصویر پس‌زمینه انتخاب شود این مورد نمایش داده نمیشود</small>
                                    </div>
{{--                                    <div class="col-md-3">--}}
{{--                                        <label class="form-label fw-semibold">رنگ دکمه‌ها</label>--}}
{{--                                        <input type="color" name="button_color" class="form-control form-control-color w-100 h-50px" value="{{ old('button_color', $settings->button_color ?? '#6366f1') }}">--}}
{{--                                    </div>--}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">رنگ متن اصلی</label>
                                        <input type="color" name="text_color" class="form-control form-control-color w-100 h-50px" value="{{ old('text_color', $settings->text_color ?? '#111827') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">رنگ متن دکمه</label>
                                        <input type="color" name="button_text_color" class="form-control form-control-color w-100 h-50px" value="{{ old('button_text_color', $settings->button_text_color ?? '#ffffff') }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">گردی دکمه‌ها</label>

                                        <div class="d-flex flex-wrap gap-2 mb-2">
                                            <button type="button" class="btn btn-outline-dark border-0 p-1 preset-radius" data-value="0px" title="مربعی">
                                                <div class="d-flex flex-column align-items-center">
                                                    <div class="rounded-0" style="width: 35px; height: 35px; background: #6362e7; opacity: 0.7;"></div>
                                                    <span class="small mt-1">مربعی</span>
                                                </div>
                                            </button>
                                            <button type="button" class="btn btn-outline-dark border-0 p-1 preset-radius" data-value="5px" title="کم">
                                                <div class="d-flex flex-column align-items-center">
                                                    <div style="width: 35px; height: 35px; background: #6362e7; opacity: 0.7; border-radius: 5px;"></div>
                                                    <span class="small mt-1">کم</span>
                                                </div>
                                            </button>
                                            <button type="button" class="btn btn-outline-dark border-0 p-1 preset-radius" data-value="10px" title="متوسط">
                                                <div class="d-flex flex-column align-items-center">
                                                    <div style="width: 35px; height: 35px; background: #6362e7; opacity: 0.7; border-radius: 10px;"></div>
                                                    <span class="small mt-1">متوسط</span>
                                                </div>
                                            </button>
                                            <button type="button" class="btn btn-outline-dark border-0 p-1 preset-radius" data-value="15px" title="زیاد">
                                                <div class="d-flex flex-column align-items-center">
                                                    <div style="width: 35px; height: 35px; background: #6362e7; opacity: 0.7; border-radius: 15px;"></div>
                                                    <span class="small mt-1">زیاد</span>
                                                </div>
                                            </button>
                                            <button type="button" class="btn btn-outline-dark border-0 p-1 preset-radius" data-value="50%" title="گرد">
                                                <div class="d-flex flex-column align-items-center">
                                                    <div class="rounded-circle" style="width: 35px; height: 35px; background: #6362e7; opacity: 0.7;"></div>
                                                    <span class="small mt-1">کاملاً گرد</span>
                                                </div>
                                            </button>
                                            <button type="button" class="btn btn-outline-dark border-0 p-1 preset-radius" data-value="999px" title="کاملاً گرد">
                                                <div class="d-flex flex-column align-items-center">
                                                    <div class="rounded-pill" style="width: 35px; height: 35px; background: #6362e7; opacity: 0.7;"></div>
                                                    <span class="small mt-1">گرد</span>
                                                </div>
                                            </button>
                                        </div>

                                        <!-- فیلد مخفی برای ارسال مقدار -->
                                        <input type="hidden"
                                               name="button_radius"
                                               id="button_radius_input"
                                               value="{{ old('button_radius', $settings->button_radius ?? '10px') }}">

                                        <!-- نمایش مقدار انتخاب شده -->
                                        <div class="d-flex align-items-center mt-2">
                                            <small class="text-muted me-2">گردی انتخاب شده:</small>
                                            <small class="text-primary fw-semibold" id="selected_value_display">10px</small>
                                        </div>

                                        @error('button_radius')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold d-block">اجازه ایندکس شدن در گوگل</label>
                                        <div class="form-check form-switch mt-2">
                                            <input class="form-check-input" type="checkbox" name="allow_index" id="allow_index" value="1"
                                                {{ old('allow_index', $settings->allow_index ?? 1) ? 'checked' : '' }}>
                                            <label class="form-check-label ms-2" for="allow_index">
                                                بله، اجازه ایندکس شدن بده (در نتایج جستجو نمایش داده شود)
                                            </label>
                                        </div>
                                        <small class="text-muted d-block mt-2">
                                            اگر خاموش باشد، صفحه از موتورهای جستجو (گوگل و غیره) مخفی می‌ماند
                                        </small>
                                        @error('allow_index')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- تصویر پس‌زمینه -->
                                    <div class="col-12">
                                        <label class="form-label fw-semibold d-block">تصویر پس‌زمینه (اختیاری)</label>
                                        <div class="upload-area @if($settings->background_image ?? false) has-preview @endif" id="bgArea">
                                            <input type="file" name="background_image" id="bgInput" class="d-none" accept="image/*">
                                            <div id="bgPlaceholder" class="{{ ($settings->background_image ?? false) ? 'd-none' : '' }} text-center">
                                                <i data-feather="image" class="icon-placeholder"></i>
                                                <div class="mt-2 fw-medium">کلیک کنید یا فایل را بکشید</div>
                                                <small class="text-muted">jpg, png, webp – حداکثر ۴MB</small>
                                            </div>
                                            <div id="bgPreview" class="{{ ($settings->background_image ?? false) ? '' : 'd-none' }} text-center">
                                                @if($settings->background_image ?? false)
                                                    <img src="{{ asset('assets/images/bio/' . $settings->background_image) }}" class="preview-img" alt="تصویر پس‌زمینه فعلی">
                                                    <small class="d-block mt-2 text-muted">فایل فعلی: {{ basename($settings->background_image) }}</small>
                                                @endif
                                            </div>
                                        </div>
                                        @error('background_image') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- فونت سفارشی -->
                                    <div class="col-12">
                                        <label class="form-label fw-semibold d-block">فونت سفارشی (اختیاری)</label>
                                        <div class="upload-area" id="fontArea">
                                            <input type="file" name="custom_font" id="fontInput" class="d-none" accept=".ttf,.otf,.woff,.woff2">
                                            <div id="fontPlaceholder" class="text-center">
                                                <i data-feather="type" class="icon-placeholder"></i>
                                                <div class="mt-2 fw-medium">فونت دلخواه خود را آپلود کنید</div>
                                                <small class="text-muted">ttf, otf, woff, woff2 – حداکثر ۵MB<br>فقط یک فایل مجاز است</small>
                                            </div>
                                            <div id="fontPreview" class="d-none text-center mt-3">
                                                @if($settings->custom_font_path ?? false)
                                                    <div class="alert alert-info small">فونت فعلی: {{ basename($settings->custom_font_path) }}</div>
                                                @endif
                                                <small class="text-success">فایل انتخاب شد. برای تغییر، دوباره کلیک کنید.</small>
                                            </div>
                                            <div id="fontWarning" class="d-none text-center mt-2">
                                                <small class="text-warning">فقط یک فونت مجاز است. برای تغییر، فایل فعلی را جایگزین کنید.</small>
                                            </div>
                                        </div>
                                        @error('custom_font') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- OG Image -->
                                    <div class="col-12">
                                        <label class="form-label fw-semibold d-block">تصویر OG (برای شبکه‌های اجتماعی)</label>
                                        <div class="upload-area @if($settings->og_image ?? false) has-preview @endif" id="ogArea">
                                            <input type="file" name="og_image" id="ogInput" class="d-none" accept="image/*">
                                            <div id="ogPlaceholder" class="{{ ($settings->og_image ?? false) ? 'd-none' : '' }} text-center">
                                                <i data-feather="share-2" class="icon-placeholder"></i>
                                                <div class="mt-2 fw-medium">تصویر پیش‌نمایش برای اشتراک‌گذاری</div>
                                            </div>
                                            <div id="ogPreview" class="{{ ($settings->og_image ?? false) ? '' : 'd-none' }} text-center">
                                                @if($settings->og_image ?? false)
                                                    <img src="{{ asset('assets/images/bio/' . $settings->og_image) }}" class="preview-img" alt="OG تصویر فعلی" style="max-height:140px;">
                                                @endif
                                            </div>
                                        </div>
                                        @error('og_image') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- Meta & OG Texts -->
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold mb-3">تنظیمات SEO و Open Graph</h6>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">عنوان صفحه (Meta Title)</label>
                                                <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $settings->meta_title ?? '') }}" maxlength="255" placeholder="عنوان جذاب برای موتورهای جستجو">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">عنوان OG (برای اشتراک‌گذاری)</label>
                                                <input type="text" name="og_title" class="form-control" value="{{ old('og_title', $settings->og_title ?? '') }}" maxlength="255">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">توضیحات متا (Meta Description)</label>
                                                <textarea name="meta_description" class="form-control" rows="2" maxlength="500" placeholder="توضیح کوتاه برای نتایج گوگل">{{ old('meta_description', $settings->meta_description ?? '') }}</textarea>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">توضیحات OG</label>
                                                <textarea name="og_description" class="form-control" rows="2" maxlength="500">{{ old('og_description', $settings->og_description ?? '') }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- قالب -->
                                    <div class="col-6">
                                        <label class="form-label fw-semibold">قالب صفحه (template)</label>
                                        <select name="template" class="form-select form-select-lg">
                                            <option value="default" {{ old('template', $settings->template ?? 'default') === 'default' ? 'selected' : '' }}>پیش‌فرض</option>
                                            <option value="minimal" {{ old('template', $settings->template) === 'minimal' ? 'selected' : '' }}>مینیمال</option>
                                            <option value="modern" {{ old('template', $settings->template) === 'modern' ? 'selected' : '' }}>مدرن</option>
{{--                                            <option value="dark" {{ old('template', $settings->template) === 'dark' ? 'selected' : '' }}>تیره</option>--}}
                                            <!-- گزینه‌های دیگر را اگر دارید اضافه کنید -->
                                        </select>
                                    </div>

                                    <!-- رمز عبور صفحه -->
                                    <div class="col-6 mt-4">
                                        <label class="form-label fw-semibold">رمز عبور برای دسترسی به صفحه (اختیاری)</label>
                                        <input type="password"
                                               name="page_password"
                                               class="form-control"
                                               autocomplete="new-password"
                                               placeholder="پروفایل رمز گذاری کنید"
                                               minlength="4"
                                               value="{{ old('page_password') }}"
                                               spellcheck="false"
                                               data-lpignore="true">

                                        <small class="text-muted d-block mt-1 mb-4">
                                            اگر خالی بگذارید، رمز قبلی حفظ می‌شود. حداقل ۴ کاراکتر.
                                        </small>
                                        @error('page_password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>

                                </div>

                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary btn-pill-soft btn-lg btn-previous">
                                        <i data-feather="arrow-right" class="me-2 rotate-180"></i> قبلی
                                    </button>

                                    <button type="submit" class="btn btn-success btn-pill-soft btn-lg">
                                        <i data-feather="save" class="me-2"></i> ذخیره تمام تغییرات
                                    </button>

                                    <button type="button" class="btn btn-primary btn-pill-soft btn-lg btn-next">
                                        بعدی <i data-feather="arrow-left" class="ms-2 rotate-180"></i>
                                    </button>
                                </div>
                            </fieldset>

                            <!-- مرحله ۴ – بلاک‌های محتوا (چیدمان صفحه) -->
                            <fieldset class="step-3 d-none">
                                <h5 class="mb-4 fw-bold text-center text-dark">
                                    <i data-feather="layout" class="me-2"></i> چیدمان صفحه (Drag & Drop)
                                </h5>

                                <p class="text-center text-muted mb-4">
                                    اجزای صفحه را بکش و رها کن تا ترتیب دلخواهت بسازی. می‌توانی هر بخش را مخفی کنی.
                                </p>

                                <div id="content-blocks-container" class="sortable-list mb-4">
                                    @php
                                        // چیدمان پیش‌فرض اگر خالی بود
                                        $blocks = old('content_blocks', $settings->content_blocks ?? [
                                            ['id' => 'avatar',       'type' => 'avatar',       'sort_order' => 1, 'visible' => true],
                                            ['id' => 'title',        'type' => 'title',        'sort_order' => 2, 'visible' => true],
                                            ['id' => 'phone',        'type' => 'phone',        'sort_order' => 3, 'visible' => true],
                                            ['id' => 'description',  'type' => 'description',  'sort_order' => 4, 'visible' => true],
                                            ['id' => 'social_links', 'type' => 'social_links', 'sort_order' => 5, 'visible' => true],
                                        ]);

                                        // مرتب‌سازی بر اساس sort_order
                                        usort($blocks, fn($a, $b) => $a['sort_order'] <=> $b['sort_order']);
                                    @endphp

                                    @foreach($blocks as $index => $block)
                                        <div class="block-row card mb-3 shadow-sm" data-id="{{ $block['id'] ?? $block['type'] }}">
                                            <div class="card-body d-flex align-items-center justify-content-between">
                                                <div class="d-flex align-items-center">
                                                    <i data-feather="move" class="me-3 text-muted"></i>
                                                    <strong>
                                                        @switch($block['type'])
                                                            @case('avatar') آواتار / لوگو @break
                                                            @case('title') عنوان صفحه @break
                                                            @case('phone') شماره تلفن / تماس @break
                                                            @case('description') توضیحات کوتاه @break
                                                            @case('social_links') شبکه‌های اجتماعی @break
                                                            @default بلاک {{ $block['type'] }}
                                                        @endswitch
                                                    </strong>
                                                </div>

                                                <div class="form-check form-switch">
                                                    <?php $blockKey = $block['id'] ?? $block['type']; ?>

                                                    <input type="hidden" name="content_blocks[<?= $blockKey ?>][id]"     value="<?= $blockKey ?>">
                                                    <input type="hidden" name="content_blocks[<?= $blockKey ?>][type]"   value="<?= $block['type'] ?>">
                                                    <input type="hidden" name="content_blocks[<?= $blockKey ?>][sort_order]"
                                                           class="sort-order-input" value="<?= $block['sort_order'] ?? ($loop->index + 1) ?>">

                                                    <input type="hidden" name="content_blocks[<?= $blockKey ?>][visible]" value="0">
                                                    <input class="form-check-input" type="checkbox"
                                                           name="content_blocks[<?= $blockKey ?>][visible]"
                                                           value="1" <?= ($block['visible'] ?? false) ? 'checked' : '' ?>>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-5 d-flex justify-content-between align-items-center gap-3 flex-wrap">
                                    <button type="button" class="btn btn-outline-secondary btn-pill-soft btn-lg btn-previous">
                                        <i data-feather="arrow-right" class="me-2 rotate-180"></i> قبلی
                                    </button>

                                    <button type="submit" class="btn btn-success btn-pill-soft btn-lg fw-bold">
                                        <i data-feather="save" class="me-2"></i> ذخیره نهایی تغییرات
                                    </button>
                                </div>
                            </fieldset>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    // تابع ایمن برای جایگزینی آیکون‌های feather
    function safeFeatherReplace() {
        if (typeof feather === 'undefined' || !feather.icons) {
            console.warn('Feather Icons لود نشده یا مشکل دارد');
            return;
        }

        document.querySelectorAll('[data-feather]').forEach(el => {
            const iconName = el.getAttribute('data-feather').trim();
            if (!iconName) {
                el.removeAttribute('data-feather');
                return;
            }

            if (feather.icons[iconName]) {
                feather.replace({ node: el });
            } else {
                console.warn(`آیکون ناموجود: ${iconName}`);
                el.removeAttribute('data-feather');
                // می‌تونی یک آیکون fallback بذاری
                el.outerHTML = '<i class="text-muted">?</i>';
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('bioEditForm');
        const steps = form.querySelectorAll('fieldset');
        let current = 0;

        function updateSteps() {
            steps.forEach((s, i) => s.classList.toggle('d-none', i !== current));

            document.querySelectorAll('.step').forEach((el, i) => {
                el.classList.toggle('active', i <= current);
            });

            document.getElementById('progress1').style.width = current >= 1 ? '100%' : '0%';
            document.getElementById('progress2').style.width = current >= 2 ? '100%' : '0%';
            document.getElementById('progress3').style.width = current >= 3 ? '100%' : '0%';

            safeFeatherReplace();
        }

        document.querySelectorAll('.btn-next').forEach(btn => {
            btn.addEventListener('click', () => {
                if (current < steps.length - 1) {
                    current++;
                    updateSteps();
                }
            });
        });

        document.querySelectorAll('.btn-previous').forEach(btn => {
            btn.addEventListener('click', () => {
                if (current > 0) {
                    current--;
                    updateSteps();
                }
            });
        });

        // Drag & Drop برای بلاک‌ها
        new Sortable(document.getElementById('content-blocks-container'), {
            animation: 150,
            // handle: '.handle',
            ghostClass: 'bg-light',
            onEnd: function (evt) {
                document.querySelectorAll('.block-row').forEach((el, index) => {
                    el.querySelector('.sort-order-input').value = index + 1;
                });
                safeFeatherReplace();
            }
        });

        updateSteps();

        // ─── آپلود آواتار ───────────────────────────────
        const avatarArea = document.getElementById('avatarArea');
        const avatarInput = document.getElementById('avatarInput');
        const avatarPlaceholder = document.getElementById('avatarPlaceholder');
        const avatarPreview = document.getElementById('avatarPreview');

        avatarArea?.addEventListener('click', () => avatarInput.click());

        avatarInput?.addEventListener('change', e => {
            const file = e.target.files[0];
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                alert('فقط تصویر مجاز است');
                return;
            }

            const reader = new FileReader();
            reader.onload = ev => {
                avatarPlaceholder?.classList.add('d-none');
                avatarPreview.innerHTML = `<img src="${ev.target.result}" class="preview-img" alt="پیش‌نمایش">`;
                avatarPreview?.classList.remove('d-none');
                avatarArea?.classList.add('has-preview');
            };
            reader.readAsDataURL(file);
        });

        // ─── آپلود پس‌زمینه ───────────────────────────────
        const bgArea = document.getElementById('bgArea');
        const bgInput = document.getElementById('bgInput');
        const bgPlaceholder = document.getElementById('bgPlaceholder');
        const bgPreview = document.getElementById('bgPreview');

        bgArea?.addEventListener('click', () => bgInput.click());

        bgInput?.addEventListener('change', e => {
            const file = e.target.files[0];
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                alert('فقط تصویر مجاز است');
                return;
            }

            const reader = new FileReader();
            reader.onload = ev => {
                bgPlaceholder?.classList.add('d-none');
                bgPreview.innerHTML = `<img src="${ev.target.result}" class="preview-img" alt="پیش‌نمایش" style="max-height:140px;">`;
                bgPreview?.classList.remove('d-none');
                bgArea?.classList.add('has-preview');
            };
            reader.readAsDataURL(file);
        });

        // ─── آپلود فونت سفارشی ───────────────────────────────
        const fontArea = document.getElementById('fontArea');
        const fontInput = document.getElementById('fontInput');
        const fontPlaceholder = document.getElementById('fontPlaceholder');
        const fontPreview = document.getElementById('fontPreview');
        const fontWarning = document.getElementById('fontWarning');

        fontArea?.addEventListener('click', () => {
            if (fontInput.files.length > 0 || fontPreview.classList.contains('d-none') === false) {
            }
            fontInput.click();
        });

        fontInput?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            const allowed = ['ttf', 'otf', 'woff', 'woff2'];
            const ext = file.name.split('.').pop().toLowerCase();
            if (!allowed.includes(ext)) {
                alert('فقط فایل‌های ttf, otf, woff, woff2 مجاز هستند');
                this.value = '';
                return;
            }

            // مخفی کردن placeholder و نمایش پیش‌نمایش
            fontPlaceholder?.classList.add('d-none');
            fontPreview?.classList.remove('d-none');
            fontWarning?.classList.remove('d-none');

            // نمایش نام فایل جدید
            fontPreview.querySelector('small')?.insertAdjacentHTML('beforebegin',
                `<div class="small text-muted mt-2">فایل انتخاب شده: ${file.name}</div>`);
        });

        // ─── آپلود OG Image ───────────────────────────────
        const ogArea = document.getElementById('ogArea');
        const ogInput = document.getElementById('ogInput');
        const ogPlaceholder = document.getElementById('ogPlaceholder');
        const ogPreview = document.getElementById('ogPreview');

        ogArea?.addEventListener('click', () => ogInput.click());

        ogInput?.addEventListener('change', e => {
            const file = e.target.files[0];
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                alert('فقط فایل تصویری مجاز است');
                return;
            }

            const reader = new FileReader();
            reader.onload = ev => {
                ogPlaceholder?.classList.add('d-none');
                ogPreview.innerHTML = `
            <img src="${ev.target.result}" class="preview-img" alt="پیش‌نمایش OG" style="max-height:140px;">
            <small class="d-block mt-2 text-muted">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
        `;
                ogPreview?.classList.remove('d-none');
                ogArea?.classList.add('has-preview');
            };
            reader.readAsDataURL(file);
        });

        // ─── مدیریت لینک‌های جدید ───────────────────────────────
        const linksContainer = document.getElementById('links-container');
        const addLinkBtn = document.getElementById('add-link-btn');
        let linkIndex = {{ $links->count() }};

        addLinkBtn?.addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'link-row';
            row.innerHTML = `
                <div class="row g-3 align-items-end">
                    <div class="col-md-1 text-center mt-4">
                        <i data-feather="link" class="text-muted"></i>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">عنوان لینک</label>
                        <input type="text" name="new_links[${linkIndex}][title]" class="form-control" required placeholder="مثال: تلگرام">
                    </div>

                    <div class="col-md-5">
                        <label class="form-label fw-semibold">آدرس لینک</label>
                        <div class="input-group">
                            <input type="text"
                                   name="new_links[${linkIndex}][url]"
                                   class="form-control"
                                   placeholder="مثال: t.me/username   یا   instagram.com/yourpage"
                                   required
                                   style="border-radius: 0 0.75rem 0.75rem 0; direction: ltr">

                            <span class="input-group-text bg-light text-muted fw-medium px-3"
                                  style="border-radius: 0.75rem 0 0 0.75rem; user-select: none; direction: ltr">
                                https://
                            </span>
                        </div>
                        <small class="form-text text-muted mt-1 preview-url" style="display: none;">
                            نمایش نهایی: <span class="text-primary">https://</span><span class="url-part"></span>
                        </small>
                    </div>

                    <div class="col-md-1 d-flex align-items-center justify-content-center">
                        <div class="form-check form-switch mt-4">
                            <input class="form-check-input" type="checkbox" name="new_links[${linkIndex}][is_active]"
                                   id="new_is_active_${linkIndex}" value="1" checked>
                            <label class="form-check-label ms-1" for="new_is_active_${linkIndex}">فعال</label>
                        </div>
                    </div>

                    <div class="col-md-1">
                        <button style="padding: .375rem .75rem; !important;" type="button" class="btn btn-outline-danger w-100 remove-link mt-4">
                            <i data-feather="trash-2"></i>
                        </button>
                    </div>
                </div>
            `;
            linksContainer.appendChild(row);
            safeFeatherReplace();
            linkIndex++;
        });

        linksContainer?.addEventListener('click', e => {
            if (e.target.closest('.remove-link')) {
                e.target.closest('.link-row').remove();
            }
        });

        safeFeatherReplace();
    });

    // پیش‌نمایش فونت
    document.getElementById('fontInput')?.addEventListener('change', function() {
        if (this.files.length > 0) {
            document.getElementById('fontPlaceholder')?.classList.add('d-none');
            document.getElementById('fontPreview')?.classList.remove('d-none');
        }
    });

    // چک لحظه‌ای custom_slug (با debounce)
    const customSlugInput = document.getElementById('custom_slug');
    const slugFeedback    = document.getElementById('custom-slug-feedback');
    const checkSlugBtn    = document.getElementById('checkSlugBtn');

    if (customSlugInput) {
        let debounceTimer;

        const checkAvailability = () => {
            const value = customSlugInput.value.trim();

            if (value.length < 3) {
                slugFeedback.innerHTML = value ? '<span class="text-warning">حداقل ۳ کاراکتر وارد کنید</span>' : '';
                slugFeedback.className = 'form-text fs-6 mt-2';
                return;
            }

            slugFeedback.innerHTML = '<span class="text-muted">در حال بررسی...</span>';
            slugFeedback.className = 'form-text fs-6 mt-2';

            fetch('{{ route('bio.check-custom-slug', $profile->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ custom_slug: value })
            })
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    const wrapper = document.getElementById('customSlugWrapper');
                    const feedback = document.getElementById('custom-slug-feedback');
                    const btn = document.getElementById('checkSlugBtn');

                    // ریست کلاس‌ها
                    wrapper.classList.remove('available', 'taken', 'is-invalid');

                    if (data.available) {
                        feedback.innerHTML = `<span class="text-success">${data.message}</span>`;
                        wrapper.classList.add('available');
                        btn.classList.add('btn-success');
                        btn.classList.remove('btn-outline-success');
                    } else {
                        feedback.innerHTML = `<span class="text-danger">${data.message}</span>`;
                        wrapper.classList.add('taken');
                        btn.classList.remove('btn-success');
                        btn.classList.add('btn-outline-danger');
                    }
                })
                .catch(err => {
                    console.error(err);
                    slugFeedback.innerHTML = '<span class="text-danger">خطا در ارتباط با سرور | <small>حرف اول کوچک باشد - فقط حروف انگلیسی</small></span>';
                });
        };

        // چک با تأخیر بعد از تایپ (debounce ~800ms)
        customSlugInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(checkAvailability, 800);
        });

        // چک دستی با دکمه (اختیاری)
        checkSlugBtn?.addEventListener('click', checkAvailability);

        // چک اولیه اگر مقدار از قبل وجود داشت
        if (customSlugInput.value.trim()) {
            setTimeout(checkAvailability, 300);
        }
    }

    function updateUrlPreview(input) {
        const container = input.closest('.row') || input.closest('.input-group').parentElement;
        const preview = container.querySelector('.preview-url');
        const urlPart = preview?.querySelector('.url-part');

        if (!preview || !urlPart) return;

        let val = input.value.trim();
        if (val) {
            // حذف پروتکل اگر کاربر اشتباهی نوشت
            val = val.replace(/^https?:\/\//i, '');
            urlPart.textContent = val;
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    }

    document.querySelectorAll('input[type="url"]').forEach(input => {
        updateUrlPreview(input);
        input.addEventListener('input', () => updateUrlPreview(input));
    });

    document.getElementById('links-container')?.addEventListener('input', e => {
        if (e.target.type === 'url') {
            updateUrlPreview(e.target);
        }
    });

    // خالی کردن دو تا فیلد custom_slug و page_password در هنگام لود شدن صفحه
    document.addEventListener('DOMContentLoaded', function() {
        // فیلد custom_slug
        const customSlug = document.getElementById('custom_slug');
        if (customSlug) {
            if (!customSlug.value.trim()) {
                customSlug.setAttribute('autocomplete', 'off');
                customSlug.setAttribute('readonly', 'readonly');

                setTimeout(() => {
                    customSlug.removeAttribute('readonly');
                }, 100);
            }
        }

        // فیلد page_password
        const pagePassword = document.querySelector('input[name="page_password"]');
        if (pagePassword) {
            if (!pagePassword.value.trim()) {
                pagePassword.setAttribute('autocomplete', 'new-password');
                pagePassword.setAttribute('readonly', 'readonly');

                setTimeout(() => {
                    pagePassword.removeAttribute('readonly');
                }, 100);
            }
        }

        console.log('مدیریت فیلدهای حساس انجام شد');
    });

    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('button_radius_input');
        const display = document.getElementById('selected_value_display');
        const presetButtons = document.querySelectorAll('.preset-radius');

        // تابع به‌روزرسانی نمایش مقدار
        function updateDisplay(value) {
            display.textContent = value;

            // به‌روزرسانی شفافیت برای گزینه انتخاب شده
            presetButtons.forEach(btn => {
                const shape = btn.querySelector('div > div');
                const currentValue = btn.getAttribute('data-value');

                // تنظیم border-radius داینامیک برای اشکال
                if (currentValue !== '0px' && currentValue !== '50%' && currentValue !== '999px') {
                    shape.style.borderRadius = currentValue;
                }

                if (currentValue === value) {
                    shape.style.opacity = '1';
                    shape.style.transform = 'scale(1.05)';
                } else {
                    shape.style.opacity = '0.7';
                    shape.style.transform = 'scale(1)';
                }
            });
        }

        // رویداد کلیک روی گزینه‌های از پیش تعریف شده
        presetButtons.forEach(button => {
            button.addEventListener('click', function() {
                const value = this.getAttribute('data-value');

                // حذف کلاس active از همه دکمه‌ها
                presetButtons.forEach(btn => {
                    btn.classList.remove('active');
                    const shape = btn.querySelector('div > div');
                    shape.style.transform = 'scale(1)';
                });

                // افزودن کلاس active به دکمه انتخاب شده
                this.classList.add('active');

                // تنظیم مقدار در فیلد مخفی
                input.value = value;

                // به‌روزرسانی نمایش مقدار
                updateDisplay(value);
            });
        });

        // مقداردهی اولیه وضعیت active
        const currentValue = input.value || '10px';
        input.value = currentValue;

        presetButtons.forEach(button => {
            if (button.getAttribute('data-value') === currentValue) {
                button.classList.add('active');
                updateDisplay(currentValue);
            }
        });
    });
</script>
@endpush
