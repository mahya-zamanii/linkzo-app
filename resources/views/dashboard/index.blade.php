@extends('layouts.master')

@section('title', 'داشبورد اصلی')

@section('content')

@push('style')
    <style>
        .dashboard-card {
            transition: transform .3s ease, box-shadow .3s ease;
            border-radius: 20px !important;
        }
        .dashboard-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 12px 30px rgba(0,0,0,.25) !important;
        }
        .dashboard-card img {
            max-height: 160px;
            object-fit: contain;
        }
        .dashboard-card .card-body {
            padding: 1rem 1.25rem 1.5rem;
        }
        .dashboard-card h5 {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }
        .dashboard-card .btn {
            font-weight: 600;
            transition: all .2s ease;
        }
        .dashboard-card .btn:hover {
            transform: scale(1.05);
        }

        /* بنر */
        .dashboard-banner {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 2rem;
            box-shadow: 0 6px 20px rgba(0,0,0,.25);
            width: 100%;
            max-height: 300px;
        }
        .dashboard-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* متن روی بنر */
        .banner-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
            font-size: 4rem; /* بزرگتر شد */
            font-weight: 900;
            font-family: 'Trebuchet MS', 'Comic Sans MS', cursive; /* حالت فانتزی */
            letter-spacing: 3px;
            text-shadow: 0 5px 15px rgba(0,0,0,.6);
            animation: pulse 2s infinite;
        }

        /* انیمیشن پالس */
        @keyframes pulse {
            0%, 100% {
                transform: translate(-50%, -50%) scale(1);
            }
            50% {
                transform: translate(-50%, -50%) scale(1.1);
            }
        }

        /* در موبایل متن مخفی بشه */
        @media (max-width: 768px) {
            .banner-text {
                display: none;
            }
        }
    </style>
@endpush

    <div class="container-fluid">

        <!-- بنر -->
        <div class="dashboard-banner">
            <img src="{{ asset('assets/images/banner4.png') }}" alt="Linkzo Banner">
            <div class="banner-text">Linkzo</div>
        </div>

        <div class="row g-4" style="margin-bottom: 15px">
            <!-- کارت 1 -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0 dashboard-card text-center">
                    <img src="{{ asset('assets/images/posters/4.png') }}" class="card-img-top p-3 mx-auto" alt="کوتاه کننده لینک">
                    <div class="card-body">
                        <h5>کوتاه‌کننده لینک ساده</h5>
                        <a href="{{ route('links.index') }}" class="btn btn-primary rounded-pill px-4">ورود</a>
                    </div>
                </div>
            </div>

            <!-- کارت 2 -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0 dashboard-card text-center">
                    <img src="{{ asset('assets/images/posters/5.png') }}" class="card-img-top p-3 mx-auto" alt="کوتاه کننده لینک">
                    <div class="card-body">
                        <h5>کوتاه‌کننده پیشرفته</h5>
                        <a href="{{ route('advanced-links.index') }}" class="btn btn-primary rounded-pill px-4">ورود</a>
                    </div>
                </div>
            </div>

            <!-- کارت 3 -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0 dashboard-card text-center">
                    <img src="{{ asset('assets/images/posters/1.png') }}" class="card-img-top p-3 mx-auto" alt="ساخت QR Code">
                    <div class="card-body">
                        <h5>ساخت QR Code</h5>
                        <a href="{{ route('qrcode.index') }}" class="btn btn-primary rounded-pill px-4">ورود</a>
                    </div>
                </div>
            </div>

            <!-- کارت 4 -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0 dashboard-card text-center">
                    <img src="{{ asset('assets/images/posters/2.png') }}" class="card-img-top p-3 mx-auto" alt="کارت ویزیت آنلاین">
                    <div class="card-body">
                        <h5>کارت ویزیت آنلاین</h5>
                        <a href="{{ route('contact-qrs.index') }}" class="btn btn-primary rounded-pill px-4">ورود</a>
                    </div>
                </div>
            </div>

            <!-- کارت 5 -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0 dashboard-card text-center">
                    <img src="{{ asset('assets/images/posters/3.png') }}" class="card-img-top p-3 mx-auto" alt="QR Code انبوه">
                    <div class="card-body">
                        <h5>QR Code انبوه</h5>
                        <a href="{{ route('bulk-qrs.index') }}" class="btn btn-primary rounded-pill px-4">ورود</a>
                    </div>
                </div>
            </div>

            <!-- کارت 6 -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0 dashboard-card text-center">
                    <img src="{{ asset('assets/images/bio.png') }}" class="card-img-top p-3 mx-auto" alt="بیوگرافی ساز bio">
                    <div class="card-body">
                        <h5>بیوگرافی ساز bio</h5>
                        <a href="{{ route('bio.index') }}" class="btn btn-primary rounded-pill px-4">ورود</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
