@extends('layouts.master')
@section('title', 'مدیریت Bio ها')

@section('content')
    <div class="container-fluid py-3">
        <div class="row">
            <div class="col-12">

                <div class="card shadow-sm border-0 rounded-4 glass-card backdrop-blur">
                    <div class="card-header bg-gradient-primary text-black d-flex align-items-center justify-content-between rounded-top-4 shadow-sm">
                        <div class="d-flex align-items-center">
                            <i data-feather="users" class="me-2"></i>
                            <h5 class="mb-0 fw-bold">مدیریت Bio Profiles</h5>
                        </div>
                        <a href="{{ route('bio.create') }}" class="btn btn-sm rounded-pill px-3 d-flex align-items-center shadow-sm btn-custom-white">
                            <span>ساخت Bio جدید</span>
                            <i data-feather="plus" class="ms-1"></i>
                        </a>
                    </div>

                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-success-advanced-links shadow-sm rounded-pill px-4 py-2 fw-semibold text-center animate-fade">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($profiles->isEmpty())
                            <div class="text-center py-5 text-muted fw-semibold fs-5">
                                هنوز هیچ Bio‌ای ثبت نشده است.
                            </div>
                        @else
                            <div class="row g-4 advanced-link-grid" id="bioGrid">
                                @foreach($profiles as $profile)
                                    <div class="col-md-6 col-lg-4 mb-4">
                                        <div style="position: relative;">
                                            @if(auth()->user()->isSuperAdmin() && $profile->user)
                                                @php
                                                    $creator = $profile->user;
                                                    $roleClass = $creator->id === auth()->id() ? 'bg-light-1' : ($creator->isSuperAdmin() ? 'bg-danger' : 'bg-primary');
                                                    $popoverContent = "سازنده: <span class='badge {$roleClass} text-white px-2 py-1'>".e($creator->name)." (".($creator->isSuperAdmin() ? 'سوپرادمین' : 'ادمین').")</span>";
                                                @endphp
                                                <div class="card-owner-badge">
                                                    @php
                                                        $creator = $profile->user;
                                                        if ($creator->id === auth()->id()) {
                                                            $badgeBgClass = 'owner-self';
                                                        } elseif ($creator->isSuperAdmin()) {
                                                            $badgeBgClass = 'owner-superadmin';
                                                        } else {
                                                            $badgeBgClass = 'owner-admin';
                                                        }
                                                    @endphp

                                                    <button type="button" class="btn-owner-info {{ $badgeBgClass }}"
                                                            data-bs-toggle="popover" data-bs-trigger="click"
                                                            data-bs-html="true" data-bs-content="{{ $popoverContent }}"
                                                            data-bs-title="👤 اطلاعات سازنده" data-bs-placement="right">
                                                        <i data-feather="info"></i>
                                                    </button>
                                                </div>
                                            @endif
                                            <div class="modern-link-card shadow-sm">

                                            <!-- هشدار تکمیل پروفایل -->
                                            @if($profile->settings && $profile->settings->created_at->eq($profile->settings->updated_at))
                                                <div class="alert alert-warning alert-dismissible fade show m-3" style="border-radius: 0.75rem;" role="alert">
                                                    <strong>پروفایل شما هنوز تکمیل نشده!</strong>
                                                    <a href="{{ route('bio.edit', $profile->id) }}" style="color: #6e3500 !important;" class="alert-link ms-1">ویرایش پروفایل</a>
                                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                </div>
                                            @endif

                                            <!-- هدر کارت -->
                                            <div class="card-header gray-02">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="avatar-wrapper">
                                                        <div class="avatar">
                                                            @if($profile->avatar)
                                                                <img src="assets/images/bio/{{ $profile->avatar }}" alt="avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                                                            @else
                                                                <i data-feather="user"></i>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <div class="status-badges">
                                                        <span class="status-badge {{ $profile->status === 'published' ? 'text-success' : 'text-secondary' }}"
                                                              data-bs-toggle="tooltip"
                                                              title="{{ $profile->status === 'published' ? 'منتشر شده' : 'پیش‌نویس' }}">
                                                            <i data-feather="{{ $profile->status === 'published' ? 'check' : 'x' }}" class="icon-sm"></i>
                                                        </span>

                                                        @if($profile->settings && $profile->settings->page_password)
                                                            <span class="status-badge text-warning"
                                                                  data-bs-toggle="tooltip"
                                                                  title="رمزدار">
                                                                <i data-feather="lock" class="icon-sm"></i>
                                                            </span>
                                                        @endif

                                                        <div class="visits-badge">
                                                            <span>{{ number_format($profile->visits_count ?? 0) }} بازدید</span>
                                                            <i data-feather="eye" class="icon-14 ms-1"></i>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="short-code mt-3 {{ $profile->custom_slug ? 'custom-slug-active' : '' }}">
                                                    <button class="copy-short btn-copy {{ $profile->custom_slug ? 'btn-success' : '' }}"
                                                            data-link="{{ url('/b/' . ($profile->custom_slug ?? $profile->slug)) }}">
                                                        <i data-feather="copy" class="icon-14"></i>
                                                    </button>

                                                    <div class="code-wrapper d-flex align-items-center gap-2 flex-wrap">
                                                        <span class="code {{ $profile->custom_slug ? 'text-success fw-bold' : 'text-dark' }}">
                                                            {{ $profile->custom_slug ?? $profile->slug }}
                                                        </span>

                                                        @if($profile->custom_slug)
                                                            <span class="badge bg-success-subtle text-success px-2 py-1" style="font-size:0.7rem">
                                                                <i style="vertical-align: middle;" data-feather="link-2" class="icon-12 ms-1"></i>
                                                                سفارشی
                                                            </span>
                                                        @endif

                                                        <span class="code-base text-muted small ms-auto">
                                                            {{ url('/b/') }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- بدنه کارت -->
                                            <div class="card-body link-item gray-02">
                                                <h6 class="mb-2">{{ $profile->title ?? 'بدون عنوان' }}</h6>
                                                <p class="description">
                                                    {{ Str::limit($profile->description, 110) }}
                                                </p>

                                                <!-- فوتر با اکشن‌ها -->
                                                <div style="border-top: 1px solid rgba(0, 0, 0, 0.06) !important; justify-content: center; padding: 25px 0 0 0" class="card-footer">
                                                    <div class="actions">
                                                        <a href="{{ url('/b/' . ($profile->custom_slug ?? $profile->slug)) }}"
                                                           class="action-btn {{ $profile->custom_slug ? 'text-success' : '' }}"
                                                           title="نمایش عمومی {{ $profile->custom_slug ? '(سفارشی)' : '' }}"
                                                           target="_blank">
                                                            <i data-feather="eye"></i>
                                                        </a>

                                                        <a href="{{ route('bio.edit', $profile->id) }}" class="action-btn" title="ویرایش">
                                                            <i data-feather="edit-3"></i>
                                                        </a>

{{--                                                        <a href="{{ route('bio.analytics', $profile->id) }}" class="action-btn" title="آنالیتیکس">--}}
{{--                                                            <i data-feather="bar-chart-2"></i>--}}
{{--                                                        </a>--}}

                                                        <form action="{{ route('bio.destroy', $profile->id) }}" method="POST" class="d-inline" onsubmit="return confirm('آیا مطمئن هستید؟')">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="action-btn text-danger" title="حذف">
                                                                <i data-feather="trash-2"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('style')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/custom.css') }}">
<style>
    .short-code.custom-slug-active {
        background: rgba(34, 197, 94, 0.08) !important;
        border: 1px solid rgba(34, 197, 94, 0.3) !important;
        border-radius: 0.75rem;
        padding: 0.75rem;
        margin: 0.5rem 0;
    }

    .short-code.custom-slug-active .btn-copy.btn-success {
        background-color: #fff !important;
        border-color: #22c55e !important;
        color: #888 !important;
    }

    .short-code.custom-slug-active .btn-copy.btn-success:hover {
        background-color: #22c55e !important;
        border-color: #22c55e !important;
        color: white !important;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        feather.replace();

        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(el => new bootstrap.Tooltip(el));

        function showToast(message) {
            const existing = document.querySelector('.custom-toast');
            if (existing) existing.remove();

            const toast = document.createElement('div');
            toast.className = 'custom-toast alert alert-success alert-success-advanced-links shadow-sm rounded-pill px-4 py-2 fw-semibold text-center animate-fade position-fixed start-50 translate-middle-x';
            toast.style.cssText = 'bottom: 2rem; z-index: 99999; min-width: 220px; max-width: 90%;';

            toast.innerHTML = `
                <div class="d-flex align-items-center justify-content-center">
                    <i data-feather="check-circle" class="me-2" style="width:20px; height:20px;"></i>
                    <div class="toast-body fw-bold">${message}</div>
                </div>
            `;

            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'btn-close btn-close-white position-absolute top-0 end-0 mt-2 me-3';
            closeBtn.style.fontSize = '0.8rem';
            closeBtn.onclick = () => toast.remove();
            toast.appendChild(closeBtn);

            document.body.appendChild(toast);

            if (window.bootstrap && bootstrap.Toast) {
                new bootstrap.Toast(toast, { delay: 2200, autohide: true }).show();
            } else {
                setTimeout(() => {
                    toast.style.transition = 'opacity 0.4s ease';
                    toast.style.opacity = '0';
                    setTimeout(() => toast.remove(), 400);
                }, 2200);
            }

            if (typeof feather !== 'undefined') feather.replace({ node: toast });
        }

        // مدیریت کپی لینک‌ها
        document.querySelectorAll('.btn-copy').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.preventDefault();

                const link = btn.getAttribute('data-link');
                if (!link) return;

                try {
                    await navigator.clipboard.writeText(link);

                    showToast('کپی شد');

                } catch (err) {
                    console.error('کپی ناموفق:', err);
                    showToast('کپی ناموفق');
                }
            });
        });
    });
</script>
@endpush
