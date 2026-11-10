@extends('layouts.master')
@section('title','جزئیات QR انبوه')

@section('content')
    <div class="container-fluid">
        <div class="row"><div class="col-sm-12">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-gradient-primary text-black d-flex align-items-center justify-content-between rounded-top-4 shadow-sm">
                        <div class="d-flex align-items-center">
                            <i data-feather="grid" class="me-2"></i>
                            <h5 class="mb-0 fw-bold">{{ $bulk_qr->title }}</h5>
                        </div>
                        <a href="{{ route('bulk-qrs.index') }}"
                           class="btn btn-sm rounded-pill px-3 d-flex align-items-center shadow-sm btn-custom-white">
                            <span>لیست</span>
                            <i data-feather="list" class="me-1"></i>
                        </a>
                    </div>

                    <div class="card-body">
                        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
                        @if(session('error'))   <div class="alert alert-danger">{{ session('error') }}</div> @endif

                        <div class="mb-3 display-align justify-content-between">
                            <span>
                                <span class="badge bg-secondary">وضعیت: {{ $bulk_qr->status }}</span>
                                <span class="badge bg-info text-dark">پیشرفت: {{ $bulk_qr->processed }} / {{ $bulk_qr->total }} ({{ $bulk_qr->progress_percent }}%)</span>
                            </span>
                            @if($bulk_qr->status === 'done')
                                <a href="{{ route('bulk-qrs.downloadZip', $bulk_qr->id) }}" class="btn btn-outline-secondary btn-sm ms-2 display-align rounded-pill">
                                    <span>دانلود ZIP</span>
                                    <i data-feather="download" class="me-1"></i>
                                </a>
                            @endif
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>عنوان</th>
                                    <th>لینک</th>
                                    <th>وضعیت</th>
                                    <th>عملیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($items as $it)
                                    <tr>
                                        <td>{{ $it->id }}</td>
                                        <td>{{ $it->title }}</td>
                                        <td>
                                            <span class="text-muted" title="{{ $it->url }}">{{ \Illuminate\Support\Str::limit($it->url, 50, '...') }}</span>
                                        </td>
                                        <td>
                                            @if($it->status === 'success')
                                                <span class="badge bg-success">موفق</span>
                                            @elseif($it->status === 'failed')
                                                <span class="badge bg-danger" title="{{ $it->error_message }}">ناموفق</span>
                                            @else
                                                <span class="badge bg-secondary">در صف</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($it->status === 'success' && $it->qr_path)
                                                <a class="btn btn-sm btn-outline-primary rounded-pill" href="{{ asset('storage/'.$it->qr_path) }}" target="_blank">مشاهده</a>
                                                <a class="btn btn-sm btn-outline-secondary rounded-pill" href="{{ route('bulk-qrs.itemDownload', $it->id) }}">دانلود</a>
                                            @else
                                                —
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted">آیتمی ثبت نشده.</td></tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">{{ $items->links() }}</div>
                    </div>
                </div>
            </div></div>
    </div>
@endsection
