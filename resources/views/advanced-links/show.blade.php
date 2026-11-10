@extends('layouts.master')
@section('title', 'جزئیات لینک پیشرفته')

@section('content')
    <div class="container-fluid">
        <div class="row"><div class="col-sm-12">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0 text-dark">
                    <i data-feather="link-2" class="icon-18 align-middle me-2"></i>
                    جزئیات لینک: <span class="text-primary">{{ $link->short_code }}</span>
                </h5>

                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <!-- همه لینک‌ها -->
                    <a href="{{ route('advanced-links.index') }}"
                     class="btn btn-outline-secondary btn-sm rounded-pill px-3 d-flex align-items-center gap-1 soft-btn">
                        <i data-feather="list" class="icon-14"></i>
                        همه
                    </a>

                    <!-- ویرایش -->
                    <a href="{{ route('advanced-links.edit', $link) }}"
                     class="btn btn-outline-primary btn-sm rounded-pill px-3 d-flex align-items-center gap-1 soft-btn">
                        <i data-feather="edit" class="icon-14"></i>
                        ویرایش
                    </a>

                    <!-- QR کد – از آیکون maximize-2 به جای qr-code استفاده کردم (شبیه QR) -->
                    <a href="{{ route('advanced-links.qr', $link) }}"
                     class="btn btn-outline-success btn-sm rounded-pill px-3 d-flex align-items-center gap-1 soft-btn">
                        <i data-feather="maximize-2" class="icon-14"></i>
                        QR
                    </a>

                    <!-- فعال/غیرفعال کردن -->
                    <form action="{{ route('advanced-links.toggle', $link) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit"
                                 class="btn {{ $link->is_active ? 'btn-outline-warning' : 'btn-outline-secondary' }} btn-sm rounded-pill px-3 d-flex align-items-center gap-1 soft-btn"
                                title="{{ $link->is_active ? 'غیرفعال کردن' : 'فعال کردن' }}">
                            <i data-feather="{{ $link->is_active ? 'pause-circle' : 'play-circle' }}" class="icon-14"></i>
                            {{ $link->is_active ? 'غیرفعال' : 'فعال' }}
                        </button>
                    </form>

                    <!-- حذف -->
                    <form action="{{ route('advanced-links.destroy', $link) }}"
                        method="POST"
                        class="d-inline"
                        onsubmit="return confirm('آیا از حذف این لینک مطمئن هستید؟');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                 class="btn btn-outline-danger btn-sm rounded-pill px-3 d-flex align-items-center gap-1 soft-btn">
                            <i data-feather="trash-2" class="icon-14"></i>
                            حذف
                        </button>
                    </form>
                </div>
            </div>

                <!-- کارت اطلاعات لینک کوتاه – نسخه ادغام شده -->
                <div class="card shadow-sm border-0 rounded-4 mt-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold d-flex align-items-center gap-2">
                            <i data-feather="link-2" class="icon-16"></i>
                            اطلاعات لینک کوتاه
                        </h5>
                        <div class="status-badges d-flex flex-wrap gap-2">
                        <span class="status-pill {{ $link->is_active ? 'active' : 'inactive' }}">
                            <i data-feather="{{ $link->is_active ? 'check-circle' : 'x-circle' }}"></i>
                            {{ $link->is_active ? 'فعال' : 'غیرفعال' }}
                        </span>
                            @if($link->is_protected)
                                <span class="status-pill protected">
                                    <i data-feather="lock"></i>
                                    رمزدار
                                </span>
                            @endif
                            @if($link->expire_at)
                                @php $expired = \Carbon\Carbon::parse($link->expire_at)->isPast(); @endphp
                                <span class="status-pill {{ $expired ? 'expired' : 'expiring' }}">
                                    <i data-feather="clock"></i>
                                    {{ $expired ? 'منقضی شده' : 'تا ' . jdate($link->expire_at)->format('Y/m/d H:i') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- لینک اصلی -->
                        <div class="info-row">
                            <div class="info-label">لینک اصلی</div>
                            <div class="info-value d-flex align-items-center gap-2 flex-wrap">
                                <button class="btn-copy btn btn-outline-primary btn-sm rounded-pill px-3 d-flex align-items-center gap-2"
                                        data-link="{{ $link->original_url }}">
                                    <i data-feather="copy" class="icon-14"></i>
                                    <span class="small">کپی</span>
                                </button>
                                <a href="{{ $link->original_url }}" target="_blank" class="text-break text-primary hover-underline">
                                    {{ Str::limit($link->original_url, 60) }}
                                </a>
                            </div>
                        </div>

                        <!-- لینک کوتاه -->
                        <div class="info-row highlight">
                            <div class="info-label">لینک کوتاه</div>
                            <div class="info-value d-flex align-items-center gap-2 flex-wrap">
                                <button class="btn-copy btn btn-primary rounded-pill px-4 shadow-sm"
                                        data-link="{{ url('/al/'.$link->short_code) }}">
                                    <i data-feather="copy" class="icon-14"></i>
                                    کپی لینک
                                </button>
                                <a href="{{ url('/al/'.$link->short_code) }}" target="_blank" class="short-url-display text-break">
                                    {{ url('/al/'.$link->short_code) }}
                                </a>
                            </div>
                        </div>

                        <!-- آمار -->
                        <div class="info-row">
                            <div class="info-label">آمار بازدید</div>
                            <div class="info-value">
                                <div class="stats-grid">
                                    <div class="stat-item">
                                        <div class="stat-value">{{ number_format($link->visits_count) }}</div>
                                        <div class="stat-label">بازدید موفق</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-value">
                                            {{ $link->last_accessed_at ? jdate($link->last_accessed_at)->ago() : '—' }}
                                        </div>

                                        <div class="stat-label">آخرین دسترسی</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- توضیحات -->
                        @if(trim($link->description))
                            <div class="info-row">
                                <div class="info-label">توضیحات</div>
                                <div class="info-value description-text">
                                    {{ $link->description }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- نمودارها -->
                <div class="row g-3">
                    <!-- کارت اول: ترند بازدید -->
                    <div class="col-lg-8 h-100">
                        <div class="card shadow-sm border-0 rounded-4 h-100 d-flex flex-column">
                            <div class="card-header bg-gradient-primary text-black d-flex align-items-center justify-content-between rounded-top-4">
                                <div class="d-flex align-items-center">
                                    <i data-feather="activity" class="me-2"></i>
                                    <h5 class="mb-0 fw-bold">ترند بازدید ۱۴ روز اخیر</h5>
                                </div>
                            </div>
                            <div class="card-body flex-grow-1 d-flex align-items-center justify-content-center p-3">
                                <div id="area-spaline" style="height: 350px; width: 700px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- کارت دوم: تفکیک موفق/ناموفق -->
                    <div class="col-lg-4 h-100">
                        <div class="card shadow-sm border-0 rounded-4 h-100 d-flex flex-column">
                            <div class="card-header bg-gradient-primary text-black  d-flex align-items-center rounded-top-4">
                                <div class="d-flex align-items-center">
                                    <i data-feather="pie-chart" class="me-2"></i>
                                    <h5 class="mb-0 fw-bold">تفکیک موفق/ناموفق</h5>
                                </div>
                            </div>
                            <div class="card-body flex-grow-1 d-flex align-items-center justify-content-center p-3">
                                <div id="donutchart" style="height: 365px;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- جدول آخرین بازدیدها -->
                <div class="card shadow-sm border-0 rounded-4 mt-4 overflow-hidden">
                    <div class="card-header bg-gradient-primary text-black d-flex align-items-center justify-content-between rounded-top-4">
                        <div class="d-flex align-items-center">
                            <i data-feather="clock" class="me-2"></i>
                            <h5 class="mb-0 fw-bold">آخرین بازدیدها</h5>
                        </div>
                        <span class="badge bg-white bg-opacity-20 text-black fs-6 px-3 py-1 rounded-pill fw-semibold">
                            {{ $recentVisits->count() }} مورد
                        </span>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle modern-table">
                                <thead class="table-light border-bottom">
                                <tr>
                                    <th class="text-dark fw-semibold ps-4">زمان</th>
                                    <th class="text-dark fw-semibold">آی‌پی</th>
                                    <th class="text-dark fw-semibold">مرجع</th>
                                    <th class="text-dark fw-semibold text-center">وضعیت</th>
                                    <th class="text-dark fw-semibold">مرورگر / دستگاه</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($recentVisits as $v)
                                    <tr class="visit-row">
                                        <td class="fw-medium ps-4">
                                            <div class="d-flex flex-column">
                                                <span>{{ jdate($v->created_at)->format('d F Y') }}</span>
                                                <small class="text-muted">{{ jdate($v->created_at)->format('H:i:s') }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <code class="bg-dark bg-opacity-10 text-white px-2 py-1 rounded small fw-medium">
                                                {{ $v->ip }}
                                            </code>
                                        </td>
                                        <td class="text-truncate" style="max-width: 220px;">
                                            @if($v->referrer)
                                                <a href="{{ $v->referrer }}" target="_blank" class="text-primary small text-decoration-none hover-underline">
                                                    {{ Str::limit(parse_url($v->referrer, PHP_URL_HOST) ?? $v->referrer, 30) }}
{{--                                                    <i data-feather="external-link" class="icon-12 ms-1 opacity-70"></i>--}}
                                                </a>
                                            @else
                                                <span class="text-muted small">مستقیم</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="status-badge {{ $v->is_success ? 'success' : 'failed' }}">
                                                <i data-feather="{{ $v->is_success ? 'check' : 'x' }}" class="icon-14"></i>
                                            </span>
                                        </td>

                                        <td class="small text-muted text-truncate" style="max-width:400px;"
                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                            title="{{ $v->user_agent }}">
                                            {{ $v->user_agent }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="d-flex flex-column align-items-center text-muted">
                                                <i data-feather="eye-off" class="icon-48 mb-3 opacity-30"></i>
                                                <div class="fw-medium">هنوز هیچ بازدیدی ثبت نشده است</div>
                                                <small class="mt-1">لینک خود را به اشتراک بگذارید تا آمار نمایش داده شود</small>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

@push('style')
<style>
.soft-btn {
    font-size: 13.5px;
    font-weight: 500;
    transition: all 0.25s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

.soft-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.1);
}

.btn-outline-primary { background-color: #fff ;border: 1px solid #a5b4fc; color: #6366f1; }
.btn-outline-primary:hover { background: #6366f1 !important; border-color: #6366f1 !important; color: #fff !important; }

.btn-outline-success { background-color: #fff ;border: 1px solid #86efac; color: #22c55e; }
.btn-outline-success:hover { background: #22c55e !important; border-color: #22c55e !important; color: #fff !important; }

.btn-outline-warning { background-color: #fff ;border: 1px solid #fde047; color: #eab308; }
.btn-outline-warning:hover { background: #facc15 !important; border-color: #facc15 !important; color: #000 !important; }

.btn-outline-danger { background-color: #fff ;border: 1px solid #fca5a5; color: #ef4444; }
.btn-outline-danger:hover { background: #ef4444 !important; border-color: #ef4444 !important; color: #fff !important; }

.btn-outline-secondary { background-color: #fff ;border: 1px solid #caced3; color: #64748b; }
.btn-outline-secondary:hover { background: #64748b !important; border-color: #64748b !important; color: #fff !important; }

.modern-table-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(16px);
    border: 1px solid rgba(0, 0, 0, 0.08);
}

.modern-table thead th {
    font-size: 14.5px;
    font-weight: 600;
    letter-spacing: 0.3px;
    border-bottom: 2px solid rgba(0, 0, 0, 0.12);
}

.modern-table tbody tr {
    transition: all 0.22s ease;
}

.modern-table tbody tr:hover {
    background: rgba(59, 130, 246, 0.05) !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
}

.visit-row td {
    padding: 12px 0 !important;
    vertical-align: middle;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: 50px;
    font-size: 12.5px;
    font-weight: 600;
    min-width: 88px;
}

.status-badge.success {
    background: rgba(34, 197, 94, 0.15);
    color: #166534;
    border: 1.5px solid rgba(34, 197, 94, 0.3);
}

.status-badge.failed {
    background: rgba(239, 68, 68, 0.12);
    color: #991b1b;
    border: 1.5px solid rgba(239, 68, 68, 0.3);
}

.hover-underline:hover {
    text-decoration: underline !important;
}
.modern-info-card {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(16px);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    border: 1px solid rgba(0,0,0,0.06);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.modern-info-card .card-header {
    padding: 20px 28px;
    background: linear-gradient(135deg, rgba(99,102,241,0.08), rgba(59,130,246,0.05));
    border-bottom: 1px solid rgba(0,0,0,0.08);
}

.modern-info-card .card-body { padding: 28px; }

.info-row {
    display: flex;
    align-items: center;
    padding: 16px 0;
    border-bottom: 1px solid rgba(0,0,0,0.06);
    /*gap: 20px;*/
}
.info-row:last-child { border-bottom: none; padding-bottom: 0; }

.info-row.highlight {
    background: rgba(59,130,246,0.04);
    border: 1px solid rgba(59,130,246,0.15);
    border-radius: 16px;
    padding: 20px;
    margin: 8px 0;
}

.info-label { width: 140px; flex-shrink: 0; font-weight: 600; color: #374151; font-size: 14px; }
.info-value { flex: 1; font-size: 15px; color: #1f2937; }

.short-url-display {
    font-family: 'JetBrains Mono', monospace;
    font-weight: 600;
    color: #1d4ed8;
    font-size: 16px;
}

.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
}

.status-pill.active    { background: rgba(34,197,94,0.15); color: #166534; border: 1px solid rgba(34,197,94,0.3); }
.status-pill.inactive  { background: rgba(107,114,128,0.15); color: #4b5563; border: 1px solid rgba(107,114,128,0.3); }
.status-pill.protected { background: rgba(239,68,68,0.12); color: #991b1b; border: 1px solid rgba(239,68,68,0.3); }
.status-pill.expiring  { background: rgba(255,193,7,0.15); color: #a16207; border: 1px solid rgba(255,193,7,0.3); }
.status-pill.expired   { background: rgba(156,163,175,0.15); color: #6b7280; border: 1px solid rgba(156,163,175,0.3); }

.stats-grid { display: grid; grid-template-columns: repeat(auto-fit,minmax(140px,1fr)); gap: 20px; }
.stat-item { text-align: center; }
.stat-value { font-size: 24px; font-weight: 700; color: #1d4ed8; }
.stat-label { font-size: 13px; color: #6b7280; margin-top: 4px; }

.description-text {
    background: rgba(0,0,0,0.03);
    padding: 14px 18px;
    border-radius: 14px;
    line-height: 1.7;
    border: 1px solid rgba(0,0,0,0.06);
}

.hover-underline { transition: all 0.2s; }
.hover-underline:hover { text-decoration: underline; }

.btn-copy {
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
}
.btn-copy:hover { transform: scale(1.05); }

.status-icon {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.25s ease;
    position: relative;
    overflow: hidden;
    box-shadow: 0 0 5px rgba(0,0,0,0.05);
}
.status-icon:hover {
    transform: scale(1.1);
    box-shadow: 0 0 12px rgba(0,0,0,0.08);
}
.status-icon i {
    width: 17px;
    height: 17px;
    z-index: 2;
}
.small-icon {
    width: 15px;
    height: 15px;
    color: #d39e00;
    z-index: 3;
}

/* --- رینگ انیمیشنی تایمر --- */
.countdown-ring {
    position: absolute;
    inset: 3px;
    transform: rotate(-90deg);
    z-index: 1;
}
.countdown-ring circle {
    fill: none;
    stroke-width: 3;
    stroke-linecap: round;
}
.countdown-ring circle.bg {
    stroke: rgba(255, 193, 7, 0.25);
}
.countdown-ring circle.progress {
    stroke: rgba(255, 193, 7, 0.9);
    stroke-dasharray: 110;
    stroke-dashoffset: 0;
    transition: stroke-dashoffset 0.6s linear;
}

/* --- تایمر متنی --- */
.countdown-timer {
    background: rgba(255,193,7,0.1);
    border: 1px dashed rgba(255,193,7,0.4);
    border-radius: 8px;
    padding: 4px 10px;
    display: inline-block;
}

/* --- کارت‌ها --- */
.link-card {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    border-radius: 20px;
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}
.link-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

/* --- دکمه‌های اکشن پایین کارت --- */
.btn-action {
    width: 36px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 10px;
    background: #f1f3f5;
    transition: all 0.2s ease;
}
.btn-action:hover {
    background: #e9ecef;
    transform: translateY(-2px);
}
.btn-action i {
    width: 18px;
    height: 18px;
}
.btn-action.text-danger:hover { background: rgba(255,0,0,0.1); }
.btn-action.text-success:hover { background: rgba(25,135,84,0.1); }
.btn-action.text-warning:hover { background: rgba(255,193,7,0.15); }
.btn-action.text-primary:hover { background: rgba(13,110,253,0.12); }

/* --- انیمیشن ورود کارت‌ها --- */
@keyframes slideIn {
    from { transform: translateY(40px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
.animate-slide {
    animation: slideIn 0.6s ease forwards;
}

/* --- Toast نوتیف ساده --- */
@keyframes slideInToast {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
.toast {
    border-radius: 8px;
    font-family: 'Vazirmatn', sans-serif;
    animation: slideInToast .3s ease;
}

/* --- واکنش‌گرا --- */
@media (max-width: 576px) {
    .action-buttons { justify-content: center; gap: .4rem; }
    .btn-action { width: 42px; height: 42px; }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
document.addEventListener('DOMContentLoaded', ()=>{
    feather.replace();
    document.querySelectorAll('.btn-copy').forEach(btn=>{
        btn.addEventListener('click', async ()=>{
            const t = btn.getAttribute('data-link');
            try { await navigator.clipboard.writeText(t); } catch {}
        });
    });

    // داده‌ها از کنترلر پاس می‌شوند:
    const labels   = @json($chartLabels ?? []);
    const success  = @json($chartDataSuccess ?? []);
    const failed   = @json($chartDataFailed ?? []);
    const successTotal = @json($successTotal ?? 0);
    const failedTotal  = @json($failedTotal ?? 0);

    // Line chart (14 days)
    var options1 = {
        chart: {
            height: 350,
            type: 'area',
            toolbar: { show: false }
        },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth' },

        series: [
            {
                name: 'موفق',
                data: success
            },
            {
                name: 'ناموفق',
                data: failed
            }
        ],

        xaxis: {
            categories: labels,
            type: 'category'
        },

        tooltip: {
            x: {
                formatter: function (val) {
                    return val;
                }
            }
        },

        colors: ["#0d6efd", "#dc3545"]
    };

    // ایجاد نمودار
    var chart1 = new ApexCharts(
        document.querySelector("#area-spaline"),
        options1
    );

    chart1.render();

    // نمودار دونات جدید
    var donutOptions = {
        chart: {
            type: 'donut',
            height: 350,
        },

        labels: ['موفق', 'ناموفق'],

        series: [
            successTotal,
            failedTotal
        ],

        legend: {
            position: 'bottom'
        },

        colors: ['#0d6efd', '#dc3545'],
    };

    var donutChart = new ApexCharts(
        document.querySelector("#donutchart"),
        donutOptions
    );

    donutChart.render();
});

</script>
@endpush
@endsection
