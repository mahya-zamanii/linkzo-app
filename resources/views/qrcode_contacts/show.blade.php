@extends('layouts.master')

@section('title', 'نمایش QR مخاطب')

@section('content')
    <div class="container-fluid">
        <div class="row"><div class="col-sm-12">

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-gradient-primary text-black d-flex align-items-center justify-content-between rounded-top-4 shadow-sm">
                        <div class="d-flex align-items-center">
                            <i data-feather="grid" class="me-2"></i>
                            <h5 class="mb-0 fw-bold">نمایش QR مخاطب</h5>
                        </div>
                        <a href="{{ route('contact-qrs.index') }}"
                           class="btn btn-sm rounded-pill px-3 d-flex align-items-center shadow-sm btn-custom-white">
                            <span>لیست</span>
                            <i data-feather="list" class="me-1"></i>
                        </a>
                    </div>

                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-2">{{ $item->title }}</h5>
                        <div class="text-muted mb-3">{{ $item->full_name }} — {{ $item->phone }}</div>
                        @if($item->website)
                            <div class="mb-3 justify-content-center display-align">
                                {{ $item->website }}
                                <i data-feather="link" class="me-1 icon-14"></i>
                            </div>
                        @endif

                        <div class="d-flex justify-content-center mb-3">
                            <div style="width:300px;height:300px">{!! $qrSvg !!}</div>
                        </div>

                        <div class="d-flex justify-content-center gap-2">
                            <a class="btn btn-outline-secondary display-align padding-link rounded-pill" href="{{ route('contact-qrs.download', $item->id) }}">
                                <span>دانلود SVG</span>
                                <i data-feather="download" class="me-1"></i>
                            </a>
                            <a style="font-weight: 700" class="btn btn-outline-dark display-align padding-link rounded-pill" href="{{ route('contact-qrs.image', $item->id) }}" target="_blank" rel="noopener">
                                <span>باز کردن در تب جدید</span>
                                <i data-feather="external-link" class="me-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
