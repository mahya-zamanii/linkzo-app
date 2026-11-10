@extends('layouts.master')
@section('title', 'لینک‌های پیشرفته')

@section('content')
    <div class="container-fluid py-3">

        <div class="row">
            <div class="col-12">

                <!-- کارت اصلی مدیریت لینک‌ها -->
                <div class="card shadow-sm border-0 rounded-4 glass-card backdrop-blur">
                    <div
                        class="card-header bg-gradient-primary text-black d-flex align-items-center justify-content-between rounded-top-4 shadow-sm">
                        <div class="d-flex align-items-center">
                            <i data-feather="link" class="me-2"></i>
                            <h5 class="mb-0 fw-bold">مدیریت لینک‌های پیشرفته</h5>
                        </div>
                        <a href="{{ route('advanced-links.create') }}"
                           class="btn btn-sm rounded-pill px-3 d-flex align-items-center shadow-sm btn-custom-white">
                            <span>ساخت لینک جدید</span>
                            <i data-feather="plus" class="ms-1"></i>
                        </a>
                    </div>

                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-success-advanced-links shadow-sm rounded-pill px-4 py-2 fw-semibold text-center animate-fade">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($links->isEmpty())
                            <div class="text-center py-5 text-muted fw-semibold fs-5">
                                هنوز هیچ لینک پیشرفته‌ای ثبت نشده است.
                            </div>
                        @else
                            <div class="row g-4 advanced-link-grid" id="linkGrid">
                                @foreach($links as $link)
                                    <div class="col-md-6 col-lg-4 mb-4">
                                        <div style="position: relative;">
                                            @if(auth()->user()->isSuperAdmin() && $link->user)
                                                @php
                                                    $creator = $link->user;
                                                    $roleClass = $creator->id === auth()->id() ? 'bg-light-1' : ($creator->isSuperAdmin() ? 'bg-danger' : 'bg-primary');
                                                    $popoverContent = "سازنده: <span class='badge {$roleClass} text-white px-2 py-1'>".e($creator->name)." (".($creator->isSuperAdmin() ? 'سوپرادمین' : 'ادمین').")</span>";
                                                @endphp
                                                <div class="card-owner-badge">
                                                    @php
                                                        $creator = $link->user;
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

                                            <div class="card-header gray-02">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="avatar-wrapper">
                                                        <div class="avatar">
                                                            <i data-feather="link-2"></i>
                                                        </div>
                                                    </div>

                                                    <div class="status-badges">
                                                        @if($link->is_protected)
                                                            <span class="status-badge text-danger"
                                                                  data-bs-toggle="tooltip"
                                                                  title="رمزدار">
                                                                <i data-feather="lock" class="icon-sm"></i>
                                                            </span>
                                                        @endif

                                                        @php
                                                            $expired = $link->expire_at && \Carbon\Carbon::parse($link->expire_at)->isPast();
                                                        @endphp

                                                        @if($link->expire_at)
                                                            <span class="status-badge {{ $expired ? 'text-secondary' : 'text-warning' }}"
                                                                  data-bs-toggle="tooltip"
                                                                  title="{{ $expired ? 'منقضی شده' : 'زمان‌دار' }}">
                                                                <i data-feather="clock" class="icon-sm"></i>
                                                            </span>
                                                        @endif

                                                        <span class="status-badge {{ $link->is_active ? 'text-success' : 'text-secondary' }}"
                                                              data-bs-toggle="tooltip"
                                                              title="{{ $link->is_active ? 'فعال' : 'غیرفعال' }}">
                                                            <i data-feather="{{ $link->is_active ? 'check' : 'x' }}" class="icon-sm"></i>
                                                        </span>

                                                        <div class="visits-badge">
                                                            <span>{{ number_format($link->visits_count) }} بازدید</span>
                                                            <i data-feather="eye" class="icon-14 ms-1"></i>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- کد کوتاه -->
                                                <div class="short-code mt-3">
                                                    <button class="copy-short btn-copy"
                                                            data-link="{{ url('/al/'.$link->short_code) }}">
                                                        <i data-feather="copy" class="icon-14"></i>
                                                    </button>
                                                    <div class="code-wrapper">
                                                        <span class="code">{{ $link->short_code }}/</span>
                                                        <span class="code-base">{{ url('/al/') }}</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- بدنه کارت -->
                                            <div class="card-body gray-02">
                                                <div class="label label-links">لینک اصلی</div>
                                                <div class="link-item original">
                                                    <button class="btn-copy" data-link="{{ $link->original_url }}">
                                                        <i data-feather="copy" class="icon-14"></i>
                                                    </button>
                                                    <div class="value text-truncate" title="{{ $link->original_url }}">
                                                        {{ Str::limit($link->original_url, 50) }}
                                                    </div>
                                                </div>

                                                <div class="label mt-3 label-links">توضیحات</div>
                                                @if(trim($link->description))
                                                    <div class="description mt-3 mb-3">
                                                        {{ $link->description }}
                                                    </div>
                                                @endif

                                                @if($link->expire_at && !$expired)
                                                    <div class="expire-timer display-timer" data-expire="{{ \Carbon\Carbon::parse($link->expire_at)->timestamp }}">
                                                        <i data-feather="clock" style="margin: 0 0 0 5px" class="icon-14"></i>
                                                        <span id="timer-{{ $link->id }}">در حال محاسبه...</span>
                                                    </div>
                                                @else
                                                    <div class="expire-timer-else display-timer">
                                                        بدون زمان انقضا
                                                    </div>
                                                @endif


                                                <div style="border-top: 0; justify-content: center; padding: 25px 0 0 0;" class="card-footer">
                                                    <div class="actions">
                                                        <a href="{{ route('advanced-links.edit', $link) }}"
                                                           class="action-btn" title="ویرایش">
                                                            <i data-feather="edit-3"></i>
                                                        </a>

                                                        <a href="{{ route('advanced-links.show', $link) }}"
                                                           class="action-btn" title="نمایش جزئیات">
                                                            <i data-feather="info"></i>
                                                        </a>

                                                        <form action="{{ route('advanced-links.toggle', $link) }}"
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="action-btn"
                                                                    title="{{ $link->is_active ? 'غیرفعال' : 'فعال' }} کردن">
                                                                <i data-feather="{{ $link->is_active ? 'pause' : 'play' }}"></i>
                                                            </button>
                                                        </form>

                                                        <a href="{{ route('advanced-links.qr', $link) }}"
                                                           class="action-btn" title="QR کد">
                                                            <svg class="icon-qr" width="20" height="20" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2">
                                                                <rect x="3" y="3" width="6" height="6" rx="1"></rect>
                                                                <rect x="15" y="3" width="6" height="6" rx="1"></rect>
                                                                <rect x="3" y="15" width="6" height="6" rx="1"></rect>
                                                                <path d="M15 15h2v2h-2zM19 15h2v6h-6v-2h4z"></path>
                                                            </svg>
                                                        </a>

                                                        <form action="{{ route('advanced-links.destroy', $link) }}"
                                                              method="POST" class="d-inline"
                                                              onsubmit="return confirm('حذف بشه؟')">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="action-btn text-danger"
                                                                    title="حذف">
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

@push('style')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/custom.css') }}">
@endpush

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    function safeRenderFeatherIcons() {
        if (typeof feather === "undefined" || !feather.icons) return;

        try {
            const nodes = Array.from(document.querySelectorAll('[data-feather]'));
            nodes.forEach(el => {
                try {
                    const name = el.getAttribute('data-feather');
                    if (name && feather.icons && feather.icons[name]) {
                        el.outerHTML = feather.icons[name].toSvg({ class: 'feather' });
                    } else {
                        el.outerHTML = '<svg class="feather feather-placeholder" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle></svg>';
                        console.warn('feather: unknown icon "', name, '" — rendered placeholder.');
                    }
                } catch (innerErr) {
                    console.warn('feather: render failed for element', el, innerErr);
                    try {
                        el.outerHTML = '<svg class="feather feather-placeholder" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle></svg>';
                    } catch {}
                }
            });
        } catch (err) {
            console.warn('feather: safeRenderFeatherIcons error', err);
        }
    }
    safeRenderFeatherIcons();

    function initCopyButtons() {
        document.querySelectorAll(".btn-copy, .copy-short, .copy-btn").forEach(btn => {
            if (btn.dataset.copyInited) return;
            btn.dataset.copyInited = "1";

            btn.addEventListener("click", async function (e) {
                e.preventDefault();
                const text = this.dataset.link;
                if (!text) return showToast('لینکی برای کپی موجود نیست');

                try {
                    await navigator.clipboard.writeText(text);
                    showToast('کپی شد');
                } catch (err) {
                    const textarea = document.createElement('textarea');
                    textarea.value = text;
                    textarea.style.position = 'fixed';
                    textarea.style.left = '-9999px';
                    document.body.appendChild(textarea);
                    textarea.select();
                    try {
                        document.execCommand('copy');
                        showToast('کپی شد');
                    } catch {
                        showToast('کپی ناموفق');
                    }
                    textarea.remove();
                }
            });
        });
    }
    initCopyButtons();

    function initExpireTimers() {
        const timers = Array.from(document.querySelectorAll('.expire-timer')).map(el => {
            const expireSec = parseInt(el.dataset.expire, 10);
            if (isNaN(expireSec)) return null;
            return { el, expireAt: expireSec * 1000, span: el.querySelector('span') || el };
        }).filter(Boolean);

        if (!timers.length) return;

        function updateAll() {
            const now = Date.now();
            timers.forEach(item => {
                const diff = item.expireAt - now;
                if (diff <= 0) {
                    if (item.span) item.span.textContent = 'منقضی شده';
                    item.el.style.background = "rgba(239,68,68,0.12)";
                    item.el.style.color = "#dc2626";
                    item.el.style.borderColor = "rgba(239,68,68,0.3)";
                    item.done = true;
                } else {
                    const d = Math.floor(diff / 86400000);
                    const h = Math.floor((diff % 86400000) / 3600000);
                    const m = Math.floor((diff % 3600000) / 60000);
                    const s = Math.floor((diff % 60000) / 1000);

                    if (item.span) {
                        item.span.textContent = d > 0
                            ? `${d} روز ${h} ساعت ${m} دقیقه`
                            : `${h}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
                    }
                }
            });

            for (let i = timers.length - 1; i >= 0; i--) {
                if (timers[i].done) timers.splice(i, 1);
            }
            if (!timers.length && intervalId) clearInterval(intervalId);
        }

        updateAll();
        const intervalId = setInterval(updateAll, 1000);
    }
    initExpireTimers();
    function showToast(message) {
        // حذف toast قبلی اگر وجود داشته باشه
        const existing = document.querySelector('.custom-toast');
        if (existing) existing.remove();

        // ایجاد toast جدید با کلاس‌های مشابه alert-success-advanced-links
        const toast = document.createElement('div');
        toast.className = 'custom-toast alert alert-success alert-success-advanced-links shadow-sm rounded-pill px-4 py-2 fw-semibold text-center animate-fade position-fixed start-50 translate-middle-x';
        toast.style.cssText = 'bottom: 2rem; z-index: 99999; min-width: 220px; max-width: 90%;';

        toast.innerHTML = `
        <div class="d-flex align-items-center justify-content-center">
            <i data-feather="check-circle" class="me-2" style="width:20px;height:20px;"></i>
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
            // fallback ساده
            setTimeout(() => {
                toast.classList.add('fade-out');
                setTimeout(() => toast.remove(), 400);
            }, 2200);
        }

        // دوباره feather رو برای آیکون چک اجرا کن
        if (typeof feather !== 'undefined') feather.replace({ node: toast });
    }

    /* --------------------------
            safeRenderFeatherIcons();
            initCopyButtons();
            initExpireTimers();
        -------------------------- */
});
document.addEventListener('DOMContentLoaded', function () {
    feather.replace();

    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
</script>
@endpush

@endsection
