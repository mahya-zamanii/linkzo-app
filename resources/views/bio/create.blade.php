@extends('layouts.master')
@section('title', 'ساخت Bio جدید')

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

    /* دکمه‌ها – شبیه نمونه شما */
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

    /* ناحیه آپلود عکس clickable */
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

    .link-row {
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: 1rem;
        padding: 1.25rem;
        margin-bottom: 1rem;
        transition: all 0.25s;
    }

    .link-row:hover {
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

    .progress {
        height: 10px;
        border-radius: 9999px;
        background: var(--gray-200);
    }

    .progress-bar {
        background: var(--primary);
        transition: width 0.5s ease;
    }

    .card .card-header {
        background-color: #ffffff;
        padding: 15px 25px;
        box-shadow: 0 -0.05rem 0.75rem rgba(0, 0, 0, 0.1) !important;
        border-bottom: 3px solid #1e2f65;
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
        position: relative;
    }
</style>
@endpush

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">

                <div class="card card-main mt-4">
                    <div class="card-header bg-gradient-primary text-black d-flex align-items-center rounded-top-4">
                        <i data-feather="plus-circle" class="me-2 icon-20"></i>
                        <h5 class="mb-0 fw-bold">ایجاد Bio جدید</h5>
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

                            <form method="POST" action="{{ route('bio.store') }}" enctype="multipart/form-data" id="bioForm" novalidate>                            @csrf

                            <!-- دو progress جداگانه با id متفاوت -->
                            <div class="d-flex align-items-center mb-5 px-2 px-md-4">
                                <div class="text-center step active">
                                    <div class="step-circle">۱</div>
                                    <small class="d-block mt-2 fw-medium text-muted">اطلاعات اصلی</small>
                                </div>

                                <div class="flex-grow-1 mx-3 mx-md-5">
                                    <div class="progress" style="height:10px;">
                                        <div class="progress-bar bg-primary" id="progress1" style="width: 0%;"></div>
                                    </div>
                                </div>

                                <div class="text-center step">
                                    <div class="step-circle">۲</div>
                                    <small class="d-block mt-2 fw-medium text-muted">لینک‌ها</small>
                                </div>

                                <div class="flex-grow-1 mx-3 mx-md-5">
                                    <div class="progress" style="height:10px;">
                                        <div class="progress-bar bg-primary" id="progress2" style="width: 0%;"></div>
                                    </div>
                                </div>

                                <div class="text-center step">
                                    <div class="step-circle">۳</div>
                                    <small class="d-block mt-2 fw-medium text-muted">ظاهر</small>
                                </div>
                            </div>

                            <!-- مرحله ۱ -->
                            <fieldset class="step-1">
                                <h5 class="mb-4 fw-bold text-center text-dark">
                                    <i data-feather="user" class="me-2"></i> مرحله ۱ – اطلاعات اصلی Bio
                                </h5>

                                <div class="row mb-4 g-3">
                                    <div class="col-md-7">
                                        <label class="form-label fw-semibold">عنوان Bio <span class="text-danger">*</span></label>
                                        <input type="text"
                                               name="title"
                                               class="form-control form-control-lg @error('title') is-invalid @enderror"
                                               value="{{ old('title') }}"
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
                                                   value="{{ old('phone') }}"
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
                                    <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                              rows="3" placeholder="درباره خودت بنویس...">{{ old('description') }}</textarea>
                                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold d-block">آواتار / عکس پروفایل (اختیاری)</label>
                                    <div class="upload-area" id="avatarArea">
                                        <input type="file" name="avatar" id="avatarInput" class="d-none" accept="image/*">

                                        <!-- placeholder اولیه -->
                                        <div id="avatarPlaceholder" class="text-center">
                                            <i data-feather="upload" class="icon-placeholder"></i>
                                            <div class="mt-2 fw-medium">کلیک کنید تا عکس انتخاب شود</div>
                                            <small class="text-muted">png, jpg, webp – حداکثر ۴ مگابایت</small>
                                        </div>

                                        <!-- جایی که پیش‌نمایش می‌آید (جایگزین نمی‌شود) -->
                                        <div id="avatarPreview" class="d-none text-center"></div>
                                    </div>
                                    @error('avatar') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                                </div>

                                <div class="mt-3 d-flex justify-content-end">
                                    <button type="button" class="btn btn-primary btn-pill-soft btn-lg btn-next">
                                        بعدی <i data-feather="arrow-left" class="ms-2 rotate-180"></i>
                                    </button>
                                </div>
                            </fieldset>

                            <!-- مرحله ۲ – لینک‌ها -->
                            <fieldset class="step-2 d-none">
                                <h5 class="mb-4 fw-bold text-center text-dark">
                                    <i data-feather="link" class="me-2"></i> مرحله ۲ – اضافه کردن لینک‌ها
                                </h5>

                                <div id="links-container" class="mb-4">
                                    <!-- لینک‌های اولیه (اگر از old دارید) -->
                                    @if(old('links'))
                                        @foreach(old('links') as $index => $linkData)
                                            <div class="row g-3 align-items-end link-row mt-3">
                                                <div class="col-md-1 text-center mt-4">
                                                    <i data-feather="link" class="text-muted"></i>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label fw-semibold">عنوان لینک</label>
                                                    <input type="text" name="links[{{$index}}][title]" class="form-control"
                                                           value="{{ old("links.$index.title") }}" required placeholder="مثال: تلگرام">
                                                </div>

                                                <div class="col-md-5">
                                                    <label class="form-label fw-semibold">آدرس لینک</label>
                                                    <div class="input-group">
                                                        <input type="text"
                                                               name="links[{{$index}}][url]"
                                                               class="form-control"
                                                               value="{{ old("links.$index.url") ? preg_replace('#^https?://#i', '', old("links.$index.url")) : '' }}"
                                                               placeholder="مثال: t.me/username   یا   instagram.com/yourpage"
                                                               required
                                                               style="border-radius: 0 0.75rem 0.75rem 0; direction: ltr">

                                                        <span class="input-group-text bg-light text-muted fw-medium px-3"
                                                              style="border-radius: 0.75rem 0 0 0.75rem; user-select: none; direction: ltr">
                                                                https://
                                                            </span>
                                                    </div>
{{--                                                    <small class="form-text text-muted mt-1 preview-url" style="display: none;">--}}
{{--                                                        نمایش نهایی: <span class="text-primary">https://</span><span class="url-part"></span>--}}
{{--                                                    </small>--}}
                                                </div>

                                                <div class="col-md-1 d-flex align-items-center justify-content-center">
                                                    <div class="form-check form-switch mt-4">
                                                        <input class="form-check-input" type="checkbox" name="links[{{$index}}][is_active]"
                                                               value="1" {{ old("links.$index.is_active") ? 'checked' : '' }}>
                                                        <label class="form-check-label ms-1">فعال</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-1">
                                                    <button style="padding: .375rem .75rem; !important;" type="button" class="btn btn-outline-danger w-100 remove-link mt-4">
                                                        <i data-feather="trash-2"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>

                                <button type="button" class="btn btn-outline-primary btn-pill-soft btn-lg w-100 mb-4" id="add-link-btn">
                                    <i data-feather="plus" class="me-2"></i> لینک جدید اضافه کن
                                </button>

                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary btn-pill-soft btn-lg btn-previous">
                                        <i data-feather="arrow-right" class="me-2 rotate-180"></i> قبلی
                                    </button>
                                    <button type="button" class="btn btn-primary btn-pill-soft btn-lg btn-next">
                                        بعدی <i data-feather="arrow-left" class="ms-2 rotate-180"></i>
                                    </button>
                                </div>
                            </fieldset>

                            <!-- مرحله ۳ -->
                            <fieldset class="step-3 d-none">
                                <h5 class="mb-4 fw-bold text-center text-dark">
                                    <i data-feather="palette" class="me-2"></i> مرحله ۳ – ظاهر و تنظیمات اولیه
                                </h5>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">رنگ پس‌زمینه</label>
                                        <input type="color" name="background_color" class="form-control form-control-color w-100" value="#f8f9fa">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">رنگ دکمه‌ها</label>
                                        <input type="color" name="button_color" class="form-control form-control-color w-100" value="#6366f1">
                                    </div>
                                </div>

                                <div class="mt-4 mb-3">
                                    <label class="form-label fw-semibold d-block">تصویر پس‌زمینه (اختیاری)</label>
                                    <div class="upload-area" id="bgArea">
                                        <input type="file" name="background_image" id="bgInput" class="d-none" accept="image/*">

                                        <!-- placeholder اولیه -->
                                        <div id="bgPlaceholder" class="text-center">
                                            <i data-feather="image" class="icon-placeholder"></i>
                                            <div class="mt-2 fw-medium">کلیک کنید تا تصویر پس‌زمینه انتخاب شود</div>
                                            <small class="text-muted">اختیاری – jpg, png, webp</small>
                                        </div>

                                        <!-- پیش‌نمایش (جایگزین نمی‌شود) -->
                                        <div id="bgPreview" class="d-none text-center"></div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">قالب (template)</label>
                                    <select name="template" class="form-select form-select-lg">
                                        <option value="default">پیش‌فرض</option>
                                        <option value="minimal">مینیمال</option>
                                        <option value="modern">مدرن</option>
{{--                                        <option value="dark">تیره</option>--}}
                                    </select>
                                </div>

                                <div class="d-flex justify-content-between mt-3">
                                    <button type="button" class="btn btn-outline-secondary btn-pill-soft btn-lg btn-previous">
                                        <i data-feather="arrow-right" class="me-2 rotate-180"></i> قبلی
                                    </button>
                                    <button type="submit" class="btn btn-success btn-pill-soft btn-lg">
                                        <i data-feather="check" class="me-2"></i> ذخیره نهایی Bio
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
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('bioForm');
            const steps = form.querySelectorAll('fieldset');
            const mainProgress = document.getElementById('mainProgress');
            const nextBtns = form.querySelectorAll('.btn-next');
            const prevBtns = form.querySelectorAll('.btn-previous');
            let current = 0;

            function update() {
                steps.forEach((s, i) => s.classList.toggle('d-none', i !== current));

                // مرحله ۱ → ۲ : پر کردن خط اول
                if (current >= 1) {
                    document.getElementById('progress1').style.width = '100%';
                } else {
                    document.getElementById('progress1').style.width = '0%';
                }

                // مرحله ۲ → ۳ : پر کردن خط دوم
                if (current >= 2) {
                    document.getElementById('progress2').style.width = '100%';
                } else {
                    document.getElementById('progress2').style.width = '0%';
                }

                document.querySelectorAll('.step').forEach((el, i) => {
                    el.classList.toggle('active', i <= current);
                });
            }
// اعتبارسنجی فیلدهای هر مرحله
            function validateStep(step) {
                const fields = step.querySelectorAll('input, select, textarea');

                for (const field of fields) {
                    if (field.disabled) continue;

                    if (!field.checkValidity()) {
                        field.reportValidity();
                        return false;
                    }
                }

                return true;
            }

// دکمه مرحله بعد
            nextBtns.forEach(button => {
                button.addEventListener('click', () => {
                    if (!validateStep(steps[current])) return;

                    if (current < steps.length - 1) {
                        current++;
                        update();
                    }
                });
            });

// دکمه مرحله قبل
            prevBtns.forEach(button => {
                button.addEventListener('click', () => {
                    if (current > 0) {
                        current--;
                        update();
                    }
                });
            });

// بررسی تمام مراحل هنگام ذخیره نهایی
            form.addEventListener('submit', (event) => {
                for (let i = 0; i < steps.length; i++) {
                    current = i;
                    update();

                    if (!validateStep(steps[i])) {
                        event.preventDefault();
                        return;
                    }
                }
            });

            update();

            update();

            // ─── آپلود آواتار ───────────────────────────────
            const avatarArea = document.getElementById('avatarArea');
            const avatarInput = document.getElementById('avatarInput');
            const avatarPlaceholder = document.getElementById('avatarPlaceholder');
            const avatarPreview = document.getElementById('avatarPreview');

            avatarArea.addEventListener('click', () => avatarInput.click());

            avatarInput.addEventListener('change', e => {
                const file = e.target.files[0];
                if (!file) return;

                if (!file.type.startsWith('image/')) {
                    alert('فقط فایل تصویری انتخاب کنید');
                    return;
                }

                const reader = new FileReader();
                reader.onload = ev => {
                    // مخفی کردن placeholder
                    avatarPlaceholder.classList.add('d-none');

                    // نمایش پیش‌نمایش
                    avatarPreview.innerHTML = `
            <img src="${ev.target.result}" class="preview-img" alt="پیش‌نمایش آواتار">
            <small class="d-block mt-2 text-muted">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
            <small class="d-block mt-1 text-primary">برای تغییر عکس دوباره کلیک کنید</small>
        `;
                    avatarPreview.classList.remove('d-none');

                    avatarArea.classList.add('has-preview');
                };

                reader.onerror = () => {
                    console.error('خطا در خواندن فایل');
                    alert('خطا در بارگذاری تصویر');
                };

                reader.readAsDataURL(file);
            });

// ─── آپلود پس‌زمینه ───────────────────────────────
            const bgArea = document.getElementById('bgArea');
            const bgInput = document.getElementById('bgInput');
            const bgPlaceholder = document.getElementById('bgPlaceholder');
            const bgPreview = document.getElementById('bgPreview');

            bgArea.addEventListener('click', () => bgInput.click());

            bgInput.addEventListener('change', e => {
                const file = e.target.files[0];
                if (!file) return;

                if (!file.type.startsWith('image/')) {
                    alert('فقط فایل تصویری انتخاب کنید');
                    return;
                }

                const reader = new FileReader();
                reader.onload = ev => {
                    bgPlaceholder.classList.add('d-none');

                    bgPreview.innerHTML = `
            <img src="${ev.target.result}" class="preview-img" alt="پیش‌نمایش پس‌زمینه" style="max-height:140px;">
            <small class="d-block mt-2 text-muted">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
            <small class="d-block mt-1 text-primary">برای تغییر دوباره کلیک کنید</small>
        `;
                    bgPreview.classList.remove('d-none');

                    bgArea.classList.add('has-preview');
                };

                reader.onerror = () => {
                    console.error('خطا در خواندن فایل پس‌زمینه');
                    alert('خطا در بارگذاری تصویر پس‌زمینه');
                };

                reader.readAsDataURL(file);
            });

        // ─── مدیریت لینک‌های ───────────────────────────────
            const linksContainer = document.getElementById('links-container');
            const addLinkBtn = document.getElementById('add-link-btn');
            let linkIndex = 0;  // از 0 شروع می‌شود (چون در create لینک قبلی نداریم)

            addLinkBtn?.addEventListener('click', () => {
                const row = document.createElement('div');
                row.className = 'row g-3 align-items-end link-row mt-3';
                row.innerHTML = `
                <div class="col-md-1 text-center mt-4">
                    <i data-feather="link" class="text-muted"></i>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">عنوان لینک</label>
                    <input type="text" name="links[${linkIndex}][title]" class="form-control" required placeholder="مثال: تلگرام">
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-semibold">آدرس لینک</label>
                    <div class="input-group">
                        <input type="text"
                               name="links[${linkIndex}][url]"
                               class="form-control"
                               placeholder="مثال: t.me/username   یا   instagram.com/yourpage"
                               required
                               style="border-radius: 0 0.75rem 0.75rem 0; direction: ltr">

                        <span class="input-group-text bg-light text-muted fw-medium px-3"
                              style="border-radius: 0.75rem 0 0 0.75rem; user-select: none; direction: ltr">
                            https://
                        </span>
                    </div>
<!--                    <small class="form-text text-muted mt-1 preview-url" style="display: none;">-->
<!--                        نمایش نهایی: <span class="text-primary">https://</span><span class="url-part"></span>-->
<!--                    </small>-->
                </div>

                <div class="col-md-1 d-flex align-items-center justify-content-center">
                    <div class="form-check form-switch mt-4">
                        <input class="form-check-input" type="checkbox" name="links[${linkIndex}][is_active]"
                               id="is_active_${linkIndex}" value="1" checked>
                        <label class="form-check-label ms-1" for="is_active_${linkIndex}">فعال</label>
                    </div>
                </div>

                <div class="col-md-1">
                    <button style="padding: .375rem .75rem; !important;" type="button" class="btn btn-outline-danger w-100 remove-link mt-4">
                        <i data-feather="trash-2"></i>
                    </button>
                </div>
            `;
                linksContainer.appendChild(row);

                feather.replace({ node: row });

                linkIndex++;
            });

            linksContainer?.addEventListener('click', e => {
                if (e.target.closest('.remove-link')) {
                    e.target.closest('.link-row').remove();
                }
            });

            function updateUrlPreview(input) {
                const container = input.closest('.row');
                const preview = container.querySelector('.preview-url');
                const urlPart = preview?.querySelector('.url-part');

                if (!preview || !urlPart) return;

                let val = input.value.trim();
                if (val) {
                    val = val.replace(/^https?:\/\//i, '');
                    urlPart.textContent = val;
                    preview.style.display = 'block';
                } else {
                    preview.style.display = 'none';
                }
            }

            document.getElementById('links-container')?.addEventListener('input', e => {
                if (e.target.type === 'text' && e.target.name.includes('[url]')) {
                    updateUrlPreview(e.target);
                }
            });

            // feather icons جایگزینی
            if (typeof feather !== 'undefined' && feather.replace) {
                try {
                    document.querySelectorAll('[data-feather]').forEach(el => {
                        const iconName = el.getAttribute('data-feather');
                        if (iconName && feather.icons[iconName]) {
                        } else {
                            el.removeAttribute('data-feather');
                        }
                    });
                    feather.replace();
                } catch (err) {
                    console.warn('Feather icons مشکل داشت:', err);
                }
            }
        });
    </script>
@endpush

