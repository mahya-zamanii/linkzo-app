<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="linkzo admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, linkzo admin template, dashboard template, flat admin template, responsive admin template, web app">
    <title>{{ $settings->site_title ?? 'Link Shortener' }} | @yield('title', 'پنل مدیریت')</title>
    @if($settings && $settings->favicon_path)
        <link rel="icon" type="image/x-icon" href="{{ asset($settings->favicon_path) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('assets/images/Link.png') }}"/>
    @endif
    <!-- Google Fonts for Poppins -->
{{--    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap" rel="stylesheet">--}}
    <!-- Font Awesome -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/font-awesome.css') }}">
    <!-- Scrollbar -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/scrollbar.css') }}">
    <!-- Bootstrap -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/bootstrap.css') }}">
    <!-- App css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
{{--    <link id="color" rel="stylesheet" href="{{ asset('assets/css/color-1.css') }}" media="screen">--}}
    <!-- Responsive css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/responsive.css') }}">
    @stack('style')
</head>
<body>
<!-- Preloader starts -->
<div class="preloder-linkzo">
    <span data-text="LINKZO">LINKZO</span>
</div>
<!-- Preloader End -->

<!-- tap on top starts-->
<div class="tap-top"><i data-feather="chevrons-up"></i></div>
<!-- tap on tap End-->

<!-- page-wrapper Start-->
<div class="page-wrapper compact-wrapper" id="pageWrapper">

    @include('layouts.header')

    <!-- Page Body Start-->
    <div class="page-body-wrapper">

        @include('layouts.sidebar')

        <div class="page-body">
            <!-- Page breadcrumb Start -->
            <div class="container-fluid">
                <div class="page-title">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            @php
                                $routeTitles = [
                                    'dashboard' => 'داشبورد',
                                    'links.index' => 'کوتاه‌کننده لینک ساده',
                                    'advanced-links.index' => 'کوتاه‌کننده پیشرفته',
                                    'advanced-links.create' => 'ساخت لینک کوتاه پیشرفته',
                                    'qrcode.index' => 'QRcode',
                                    'contact-qrs.index' => 'مخاطب‌های QR',
                                    'bulk-qrs.index' => 'QR انبوه',
                                    'profile.edit' => 'داشبورد مدیریت',
                                    'bio.edit' => 'بیوگرافی ساز | ویرایش',
                                    'bio.index' => 'بیوگرافی ساز',
                                ];
                                $currentRoute = request()->route()->getName();
                                $pageTitle = $routeTitles[$currentRoute] ?? 'صفحه ساده';
                            @endphp
                            <h3>{{ $pageTitle }}</h3>
                        </div>
                        <div class="col-12 col-sm-6">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard') }}">
                                        <i data-feather="home"></i>
                                    </a>
                                </li>
                                @if ($currentRoute !== 'dashboard')
                                    <li class="breadcrumb-item"> داشبورد </li>
                                    <li class="breadcrumb-item active">{{ $pageTitle }}</li>
                                @else
                                    <li class="breadcrumb-item active">داشبورد</li>
                                @endif
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Page breadcrumb End -->

            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">

                        @yield('content')

                    </div>
                </div>
            </div>
        </div>

        @include('layouts.footer')

    </div>
</div>

<!-- latest jquery -->
<script src="{{ asset('/assets/js/jquery-3.5.1.min.js') }}"></script>
<!-- Bootstrap js -->
<script src="{{ asset('assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
<!-- Feather icon js -->
<script src="{{ asset('assets/js/icons/feather-icon/feather.min.js') }}"></script>
<script src="{{ asset('assets/js/icons/feather-icon/feather-icon.js') }}"></script>
<!-- Scrollbar js -->
<script src="{{ asset('assets/js/scrollbar/simplebar.js') }}"></script>
<script src="{{ asset('assets/js/scrollbar/custom.js') }}"></script>
<!-- Sidebar jquery -->
<script src="{{ asset('assets/js/config.js') }}"></script>
<!-- Plugins JS start -->
<script src="{{ asset('assets/js/sidebar-menu.js') }}"></script>
<!-- Plugins JS End -->
<!-- Theme js -->
<script src="{{ asset('assets/js/script.js') }}"></script>
<!-- Preloader JS -->
@stack('scripts')
</body>
</html>
