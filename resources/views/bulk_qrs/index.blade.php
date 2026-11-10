@extends('layouts.master')
@section('title','QR انبوه')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-gradient-primary text-black d-flex align-items-center justify-content-between rounded-top-4 shadow-sm">
                        <div class="d-flex align-items-center">
                            <i data-feather="grid" class="me-2"></i>
                            <h5 class="mb-0 fw-bold">تولید QR انبوه</h5>
                        </div>
                        <a href="{{ route('bulk-qrs.create') }}" class="btn btn-sm rounded-pill px-3 d-flex align-items-center shadow-sm btn-custom-white">
                            <span>آپلود فایل جدید</span>
                            <i data-feather="upload" class="me-1"></i>
                        </a>
                    </div>

                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        @if($batches->isEmpty())
                            <p class="text-muted">تا الان فایل انبوهی ثبت نشده.</p>
                        @else
                            <div class="row g-4">
                                @foreach($batches as $b)
                                    <div class="col-md-6 col-lg-6 col-xl-4">
                                        <div style="position: relative;">
                                            @if(auth()->user()->isSuperAdmin() && $b->user)
                                                @php
                                                    $creator = $b->user;
                                                    $roleClass = $creator->id === auth()->id() ? 'bg-light-1' : ($creator->isSuperAdmin() ? 'bg-danger' : 'bg-primary');
                                                    $popoverContent = "سازنده: <span class='badge {$roleClass} text-white px-2 py-1'>".e($creator->name)." (".($creator->isSuperAdmin() ? 'سوپرادمین' : 'ادمین').")</span>";
                                                @endphp
                                                <div class="card-owner-badge">
                                                    @php
                                                        $creator = $b->user;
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
                                            <div class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden position-relative elegant-card custom-card gray-02">
                                            <div class="card-body p-4 d-flex flex-column justify-content-between">

                                                <!-- عنوان و وضعیت -->
                                                <div class="d-flex align-items-center justify-content-between mb-3">
                                                    <h5 class="fw-bold mb-0 text-dark text-truncate" style="max-width: 65%;">
                                                        {{ $b->title }}
                                                    </h5>
                                                    <span class="badge bg-{{ $b->status === 'done' ? 'success' : ($b->status === 'processing' ? 'warning' : 'danger') }}-subtle
                                                             text-{{ $b->status === 'done' ? 'success' : ($b->status === 'processing' ? 'warning' : 'danger') }}
                                                             rounded-pill px-3 py-2 fw-medium d-flex align-items-center">
                                                    {{ $b->status === 'done' ? 'تکمیل' : ($b->status === 'processing' ? 'در حال پردازش' : 'خطا') }}
                                                    <i data-feather="{{ $b->status === 'done' ? 'check' : ($b->status === 'processing' ? 'clock' : 'x-circle') }}" class="me-1 icon-16"></i>
                                                </span>
                                                </div>

                                                <!-- نوار پیشرفت -->
                                                <div class="mb-4">
                                                    <div class="progress progress-slim" style="height: 16px; border-radius: 10px; background: linear-gradient(90deg, #f8f9fa 0%, #e9ecef 100%);">
                                                        <div class="progress-bar bg-gradient-primary rounded-pill" role="progressbar"
                                                             style="width: {{ $b->progress_percent }}%; transition: width 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);"
                                                             aria-valuenow="{{ $b->progress_percent }}" aria-valuemin="0" aria-valuemax="100">
                                                            <span class="progress-label">{{ $b->progress_percent }}%</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- آمار -->
                                                <div class="d-flex justify-content-between mb-3">
                                                    <div class="text-center">
                                                        <div class="fw-bold text-primary fs-4">{{ $b->processed }}</div>
                                                        <div class="text-muted small">پردازش شده</div>
                                                    </div>
                                                    <div class="text-center">
                                                        <div class="fw-bold text-primary fs-4">{{ $b->total }}</div>
                                                        <div class="text-muted small">کل</div>
                                                    </div>
                                                </div>

                                                <!-- تاریخ -->
                                                <div class="text-muted small text-center">
                                                    <div class="d-flex align-items-center justify-content-center mb-2">
                                                        <span>{{ \Morilog\Jalali\Jalalian::fromCarbon($b->created_at)->format('Y/m/d') }}</span>
                                                        <i data-feather="calendar" class="me-1 icon-14 text-primary"></i>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- فوتر با دکمه‌ها -->
                                            <div class="card-footer row">
                                                <div class="col-6 col-sm-6">
                                                    <a href="{{ route('bulk-qrs.show', $b->id) }}"
                                                       class="btn btn-sm btn-outline-primary rounded-pill w-100">
                                                        مشاهده
                                                    </a>
                                                </div>

                                                @if($b->status === 'done')
                                                    <div class="col-6 col-sm-6">
                                                        <a href="{{ route('bulk-qrs.downloadZip', $b->id) }}" style="background-color: #fff !important;" class="btn btn-sm btn-outline-secondary rounded-pill w-100">دانلود ZIP</a>
                                                    </div>
                                                @endif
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
