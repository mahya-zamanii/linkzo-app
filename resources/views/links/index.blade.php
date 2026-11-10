@extends('layouts.master')

@section('title', 'Linkzo مدیریت لینک‌ها')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12"> 
                <!-- کارت اصلی -->
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-gradient-primary text-black d-flex align-items-center rounded-top-4">
                        <i data-feather="link" class="me-2"></i>
                        <h5 class="mb-0 fw-bold">مدیریت لینک‌ها</h5>
                    </div>
                    <div class="card-body">


                    <!-- نمایش ارورها -->
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>خطا(ها):</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="بستن"></button>
                        </div>
                    @endif



                        <!-- فرم افزودن لینک -->
                        <form action="{{ route('links.store') }}" method="POST" class="mb-4">
                            @csrf
                            <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden mb-3">
                                <span class="input-group-text bg-light border-0 padding-link">
                                    <i data-feather="link" class="text-primary"></i>
                                </span>
                                <input type="text" value="https://" name="original_url" class="form-control border-0 padding-link"
                                       placeholder="آدرس خود را اینجا وارد کنید..." required>
                                <button class="btn btn-primary px-4 padding-link d-flex" type="submit">
                                    <div>کوتاه کن</div>
                                    <i data-feather="send" class="me-1 send-link"></i>
                                </button>
                            </div>
                            <div class="form-group">
                                <textarea name="description" class="form-control border-0 shadow-sm rounded-4 padding-link"
                                          placeholder="توضیحات (اختیاری)" rows="3" maxlength="255"></textarea>
                            </div>
                        </form>
                        
                        <div class="col-12"><hr></div>
                                                
                        <!-- کارت‌ها به صورت Grid -->
                        <div class="row g-4">
                            @foreach($links as $link)
                                <div class="col-md-6 col-lg-4">
                                    <div style="position: relative;">
                                        @if(auth()->user()->isSuperAdmin() && $link->user)
                                            @php
                                                $creator = $link->user;
                                                if ($creator->id === auth()->id()) {
                                                    $roleClass = 'bg-light-1';
                                                    $badgeBgClass = 'owner-self';
                                                } elseif ($creator->isSuperAdmin()) {
                                                    $roleClass = 'bg-danger';
                                                    $badgeBgClass = 'owner-superadmin';
                                                } else {
                                                    $roleClass = 'bg-primary';
                                                    $badgeBgClass = 'owner-admin';
                                                }
                                                $creatorName = e($creator->name);
                                                $creatorRole = $creator->isSuperAdmin() ? 'سوپرادمین' : 'ادمین';
                                                $popoverContent = "سازنده: <span class='badge {$roleClass} text-white px-2 py-1'>{$creatorName} ({$creatorRole})</span>";
                                            @endphp
                                            <div class="card-owner-badge">
                                                <button type="button" class="btn-owner-info {{ $badgeBgClass }}"
                                                        data-bs-toggle="popover" data-bs-trigger="click"
                                                        data-bs-html="true" data-bs-content="{{ $popoverContent }}"
                                                        data-bs-title="👤 اطلاعات سازنده" data-bs-placement="right">
                                                    <i data-feather="info"></i>
                                                </button>
                                            </div>
                                        @endif
                                        <div class="card link-modern h-100 shadow-sm border-0 rounded-4 gray-02">
                                        <div class="card-body d-flex flex-column">
                                            @if(!app()->environment('production'))
                                                <div class="alert alert-warning border-0 shadow-sm rounded-4 d-flex align-items-center mb-4" role="alert"
                                                     style="background: linear-gradient(90deg, #fff3cd, #ffeeba); color: #856404;">
                                                    <i data-feather="alert-triangle" class="me-2 icon-20"></i>
                                                    <div class="fw-bold">
                                                        ⚠️ این یک <strong>محیط تستی</strong> است. لینک‌های کوتاه به‌دلیل مسائل امنیتی در این حالت <strong>غیرفعال</strong> هستند.
                                                    </div>
                                                </div>
                                            @endif
                                            <!-- لینک اصلی -->
                                            <div class="mb-3 d-flex align-items-center gap-2">
                                                <button class="btn btn-sm btn-outline-light rounded-circle copy-btn"
                                                        data-link="{{ $link->original_url }}" title="کپی لینک">
                                                    <i data-feather="copy" class="icon-14"></i>
                                                </button>
                                                <div class="flex-grow-1 w-75">
                                                    <span class="badge bg-gradient-primary px-2 py-1 rounded-pill color-size">لینک اصلی</span>
                                                    <p class="text-truncate fw-semibold mb-0" data-bs-toggle="tooltip"
                                                       title="{{ $link->original_url }}">
                                                        {{ Str::limit($link->original_url, 50, '...') }}
                                                    </p>
                                                </div>
                                            </div>
                                            <!-- لینک کوتاه -->
                                            <div class="mb-3 d-flex align-items-center gap-2">
                                                <button class="btn btn-sm btn-outline-light rounded-circle copy-btn"
                                                        data-link="{{ url('/l/' . $link->short_code) }}" title="کپی لینک کوتاه">
                                                    <i data-feather="copy" class="icon-14"></i>
                                                </button>
                                                <div class="flex-grow-1 w-75">
                                                    <span class="badge bg-gradient-success px-2 py-1 rounded-pill color-size">لینک کوتاه</span>
                                                    <p class="fw-bold mb-0">
                                                        <a href="{{ url('/l/' . $link->short_code) }}" target="_blank"
                                                           class="text-decoration-none text-success-emphasis" data-bs-toggle="tooltip"
                                                           title="{{ url('/l/' . $link->short_code) }}">
                                                            {{ Str::limit(url('/l/' . $link->short_code), 50, '...') }}
                                                        </a>
                                                    </p>
                                                </div>
                                            </div>
                                            <!-- توضیحات -->
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="flex-grow-1 w-75">
                                                    <span class="badge bg-gradient-info px-2 py-1 rounded-pill color-size">توضیحات</span>
                                                    <p class="text-truncate mb-0" data-bs-toggle="tooltip"
                                                       title="{{ $link->description ?? 'بدون توضیحات' }}">
                                                        {{ $link->description ? Str::limit($link->description, 50, '...') : 'بدون توضیحات' }}
                                                    </p>
                                                </div>
                                            </div>
                                            <!-- آمار + QR -->
                                            <div class="mt-auto d-flex justify-content-center align-items-center gap-3">
                                                <span style="padding: 10px !important;" class="badge bg-dark bg-opacity-75 text-light px-3 py-2 rounded-pill d-flex align-items-center">
                                                    <span>{{ $link->visits }} بازدید</span>
                                                    <i data-feather="eye" class="me-1"></i>
                                                </span>
                                                <a href="{{ route('links.qr', $link->id) }}"
                                                   class="btn btn-sm btn-gradient rounded-pill px-3 d-flex align-items-center">
                                                    QR
                                                    <i data-feather="grid" class="me-1"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize Bootstrap tooltips
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));

            // Handle copy button clicks
            document.querySelectorAll('.copy-btn').forEach(btn => {
                btn.addEventListener('click', async () => {
                    const text = btn.getAttribute('data-link');
                    try {
                        await navigator.clipboard.writeText(text);
                        showToast('لینک با موفقیت کپی شد!', 'success');
                    } catch {
                        fallbackCopyText(text);
                    }
                });
            });

            // Fallback for copying text when clipboard API fails
            function fallbackCopyText(text) {
                const textarea = document.createElement('textarea');
                textarea.value = text;
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
                showToast('لینک با موفقیت کپی شد!', 'success');
            }

            function showToast(message, type = 'success') {
                const toastHTML = `
            <div class="toast align-items-center text-white bg-${type} border-0 shadow-lg" role="alert" style="width: fit-content; font-weight: 600; animation: slideIn 0.3s ease-in-out;">
                <div class="d-flex align-items-center">
                    <div class="toast-body d-flex align-items-center font-link">
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-red me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;
                const container = document.createElement('div');
                container.className = 'position-fixed bottom-0 end-0 p-3';
                container.style.zIndex = '1055';
                container.innerHTML = toastHTML;
                document.body.appendChild(container);

                const toast = new bootstrap.Toast(container.querySelector('.toast'), {
                    animation: true,
                    autohide: true,
                    delay: 400000
                });
                toast.show();

                // Remove toast after it hides
                container.querySelector('.toast').addEventListener('hidden.bs.toast', () => {
                    container.remove();
                });
            }

            // Replace feather icons
            feather.replace();
        });

        // Add CSS animation and styles for toast
        const style = document.createElement('style');
        style.innerHTML = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            .toast {
                border-radius: 8px;
                font-family: 'Vazirmatn', sans-serif;
            }
            .btn-close-red {
                background: transparent url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ff0000'%3e%3cpath d='M.293.293a1 1 0 011.414 0L8 6.586 14.293.293a1 1 0 111.414 1.414L9.414 8l6.293 6.293a1 1 0 01-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 01-1.414-1.414L6.586 8 .293 1.707A1 1 0 01.293.293z'/%3e%3c/svg%3e") center/1em auto no-repeat;
                opacity: 1;
            }
            .btn-close-red:hover {
                opacity: 0.7;
            }
        `;
        document.head.appendChild(style);
    </script>
@endpush

@push('style')
    <style>
        .mock {
            background: linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.02));
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 16px;
            padding: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,.25);
            transition: transform .3s ease, box-shadow .3s ease;
        }
        .mock:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,.35);
        }
        .mock .row {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .mock .badge {
            display: inline-block;
            font-weight: 600;
            font-size: 13px;
            color: #cbd5e1;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.08);
            padding: 4px 10px;
            border-radius: 999px;
            white-space: nowrap;
        }
        .mock .url {
            flex: 1;
            padding: 6px 10px;
            border-radius: 10px;
            background: #0b1220;
            border: 1px dashed rgba(148,163,184,.25);
            font-size: 14px;
            color: #93c5fd;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .badge svg {

        }
    </style>
@endpush
