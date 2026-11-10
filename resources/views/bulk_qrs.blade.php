@extends('layouts.master')
@section('title','QR انبوه')

@section('content')
    <div class="container-fluid">
        <div class="row"><div class="col-sm-12">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-gradient-primary text-white d-flex align-items-center rounded-top-4">
                        <i data-feather="grid" class="me-2"></i>
                        <h5 class="mb-0 fw-bold">تولید QR انبوه</h5>
                        <a href="{{ route('bulk-qrs.create') }}" class="btn btn-light ms-auto">
                            <i data-feather="upload" class="me-1"></i> آپلود فایل جدید
                        </a>
                    </div>
                    <div class="card-body">
                        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
                        @if(session('error'))   <div class="alert alert-danger">{{ session('error') }}</div> @endif

                        @if($batches->isEmpty())
                            <p class="text-muted">تا الان فایل انبوهی ثبت نشده.</p>
                        @else
                            <div class="row g-3">
                                @foreach($batches as $b)
                                    <div class="col-md-4">
                                        <div class="card h-100 shadow-sm border-0 rounded-3">
                                            <div class="card-body">
                                                <h6 class="fw-bold mb-1">{{ $b->title }}</h6>
                                                <div class="small text-muted mb-1">وضعیت: {{ $b->status }}</div>
                                                <div class="small text-muted">پیشرفت: {{ $b->processed }} / {{ $b->total }} ({{ $b->progress_percent }}%)</div>
                                            </div>
                                            <div class="card-footer bg-white border-0 d-flex justify-content-between">
                                                <a class="btn btn-sm btn-outline-primary" href="{{ route('bulk-qrs.show', $b->id) }}">مشاهده</a>
                                                @if($b->status === 'done')
                                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('bulk-qrs.downloadZip', $b->id) }}">دانلود ZIP</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-3">{{ $batches->links() }}</div>
                        @endif
                    </div>
                </div>
            </div></div>
    </div>
@endsection
