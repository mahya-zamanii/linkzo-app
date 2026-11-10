@php
    use Morilog\Jalali\Jalalian;
@endphp

<div class="notification-list">
    @forelse($activityLogs as $index => $log)
        <div class="notification-item px-3 border-bottom" style="border-bottom: 1px solid #1e2f65 !important; padding-top: 0.46rem !important; padding-bottom: 0.46rem !important;">
            <div class="d-flex align-items-center gap-2">
                <!-- آیکون با توجه به نوع عمل -->
                <div class="notification-icon rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width: 32px; height: 32px; background-color: {{ $colors[$index % 4] }};">
                    @if($log->action == 'created')
                        <i class="bx bx-plus-circle fs-6"></i>
                    @elseif($log->action == 'updated')
                        <i class="bx bx-edit fs-6"></i>
                    @elseif($log->action == 'deleted')
                        <i class="bx bx-trash fs-6"></i>
                    @else
                        <i class="bx bx-bell fs-6"></i>
                    @endif
                </div>

                <!-- محتوا -->
                <div class="flex-grow-1" style="min-width: 0;">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-1">
                        <div class="d-flex align-items-center gap-1 flex-wrap">
                            <span class="fw-semibold small">{{ $log->user ? $log->user->name : 'سیستم' }}</span>
                            <span class="text-muted" style="font-size: 10px;">
                                <i class="bx bx-time me-1"></i>
                                {{ Jalalian::fromDateTime($log->created_at)->format('Y/m/d H:i') }}
                            </span>
                        </div>
                        <span class="badge bg-light text-muted" style="font-size: 10px; padding: 2px 6px;">
                            @if($log->action == 'created')
                                ایجاد
                            @elseif($log->action == 'updated')
                                ویرایش
                            @elseif($log->action == 'deleted')
                                حذف
                            @else
                                {{ $log->action }}
                            @endif
                        </span>
                    </div>

                    <p class="mb-0 text-muted small" style="font-size: 12px;">
                        <span style="font-weight: 600; background-color: #e9ecef; color: #6362e7; padding: 2px 8px; border-radius: 4px;">
                            {{ $log->description ?? $log->action }}
                        </span>
                        <span class="mx-1">در</span>
                        <span style="background-color: #f8f9fa; color: #6c757d; padding: 2px 8px; border-radius: 4px;">
                            {{ $log->model_type ? class_basename($log->model_type) : 'سیستم' }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-4">
            <i class="bx bx-bell-off fs-4 text-muted"></i>
            <p class="text-muted small mt-1 mb-0">هیچ فعالیتی ثبت نشده است</p>
        </div>
    @endforelse
</div>

<!-- صفحه‌بندی سفارشی -->
@if($activityLogs->hasPages())
    <div class="custom-pagination px-3 py-2 border-top d-flex justify-content-center">
        <nav aria-label="Page navigation">
            <ul class="pagination pagination-sm mb-0">
                {{-- دکمه قبلی --}}
                @if($activityLogs->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">&raquo;</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link ajax-page-link" href="#" data-page="{{ $activityLogs->currentPage() - 1 }}">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                @endif

                {{-- شماره صفحات --}}
                @php
                    $currentPage = $activityLogs->currentPage();
                    $lastPage = $activityLogs->lastPage();
                    $start = max(1, $currentPage - 2);
                    $end = min($lastPage, $currentPage + 2);

                    if ($start > 1) {
                        echo '<li class="page-item"><a class="page-link ajax-page-link" href="#" data-page="1">1</a></li>';
                        if ($start > 2) {
                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                    }

                    for ($i = $start; $i <= $end; $i++) {
                        if ($i == $currentPage) {
                            echo '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
                        } else {
                            echo '<li class="page-item"><a class="page-link ajax-page-link" href="#" data-page="' . $i . '">' . $i . '</a></li>';
                        }
                    }

                    if ($end < $lastPage) {
                        if ($end < $lastPage - 1) {
                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                        echo '<li class="page-item"><a class="page-link ajax-page-link" href="#" data-page="' . $lastPage . '">' . $lastPage . '</a></li>';
                    }
                @endphp

                {{-- دکمه بعدی --}}
                @if($activityLogs->hasMorePages())
                    <li class="page-item">
                        <a class="page-link ajax-page-link" href="#" data-page="{{ $activityLogs->currentPage() + 1 }}">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link">&laquo;</span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
@endif
