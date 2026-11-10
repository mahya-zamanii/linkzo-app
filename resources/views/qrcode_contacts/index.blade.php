@extends('layouts.master')

@section('title', 'لیست QR مخاطب‌ها')

@section('content')
    <div class="container-fluid">
        <div class="row"><div class="col-sm-12">

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-gradient-primary text-black d-flex align-items-center justify-content-between rounded-top-4 shadow-sm">
                        <div class="d-flex align-items-center">
                            <i data-feather="grid" class="me-2"></i>
                            <h5 class="mb-0 fw-bold">لیست QR مخاطب‌ها</h5>
                        </div>
                        <a href="{{ route('contact-qrs.create') }}"
                           class="btn btn-sm rounded-pill px-3 d-flex align-items-center shadow-sm btn-custom-white">
                            <span>جدید</span>
                            <i data-feather="plus" class="me-1"></i>
                        </a>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if($items->isEmpty())
                            <p class="text-muted">موردی ثبت نشده است.</p>
                        @else
                            <div class="row g-3">
                                @foreach($items as $it)
                                    <div class="col-md-6 col-lg-6 col-xl-4 box-col-4">
                                        <div style="position: relative;">
                                            @if(auth()->user()->isSuperAdmin() && $it->user)
                                                @php
                                                    $creator = $it->user;
                                                    $roleClass = $creator->id === auth()->id() ? 'bg-light-1' : ($creator->isSuperAdmin() ? 'bg-danger' : 'bg-primary');
                                                    $popoverContent = "سازنده: <span class='badge {$roleClass} text-white px-2 py-1'>".e($creator->name)." (".($creator->isSuperAdmin() ? 'سوپرادمین' : 'ادمین').")</span>";
                                                @endphp
                                                <div class="card-owner-badge">
                                                    @php
                                                        $creator = $it->user;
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
                                            <div class="card custom-card shadow-sm border-0">
                                            <div class="card-header">
                                                <img class="img-fluid" src="{{ asset('assets/images/user-card/3.jpg') }}" alt="">
                                            </div>
                                            <div class="card-profile">
                                                <img style="filter: brightness(100%) saturate(10%) invert(0%) sepia(40%) saturate(500%) hue-rotate(180deg);" class="rounded-circle" src="{{ asset('assets/images/3.jpg') }}" alt="logo admin">
                                            </div>
                                            <div class="text-center profile-details">
                                                <a href="{{ route('contact-qrs.show', $it->id) }}">
                                                    <h4>{{ $it->full_name }}</h4>
                                                </a>
                                                <h6>{{ $it->title }}</h6>
                                            </div>
                                            <ul class="card-social">
                                                @if($it->website)
                                                    <li><a href="{{ $it->website }}"><i class="fa fa-link"></i></a></li>
                                                @endif
                                                <li><a href="tel:{{ $it->phone }}"><i class="fa fa-phone"></i></a></li>
                                            </ul>
                                            <div class="card-footer row">
                                                <div class="col-6 col-sm-6">
                                                    <a href="{{ route('contact-qrs.show', $it->id) }}" class="btn btn-sm btn-outline-primary rounded-pill w-100">مشاهده</a>
                                                </div>
                                                <div class="col-6 col-sm-6">
                                                    <a href="{{ route('contact-qrs.download', $it->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill w-100">دانلود SVG</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <div class="mt-3">
                                {{ $items->links() }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
