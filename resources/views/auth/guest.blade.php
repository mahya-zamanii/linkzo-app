<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="linkzo admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, linkzo admin template, dashboard template, flat admin template, responsive admin template, web app">
    <title>{{ $settings->site_title ?? 'Link Shortener' }} | @yield('title', 'Linkzo پنل مدیریت')</title>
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

<!-- Content -->
@yield('content')

<!-- latest jquery -->
<script src="{{ asset('/assets/js/jquery-3.5.1.min.js') }}"></script>
<!-- Bootstrap js -->
<script src="{{ asset('assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
<!-- Feather icon js -->
<script src="{{ asset('assets/js/icons/feather-icon/feather.min.js') }}"></script>
<script src="{{ asset('assets/js/icons/feather-icon/feather-icon.js') }}"></script>
<!-- Scrollbar js -->
{{--<script src="{{ asset('assets/js/scrollbar/simplebar.js') }}"></script>--}}
{{--<script src="{{ asset('assets/js/scrollbar/custom.js') }}"></script>--}}
<!-- Sidebar jquery -->
<script src="{{ asset('assets/js/config.js') }}"></script>
<!-- Plugins JS start -->
{{--<script src="{{ asset('assets/js/sidebar-menu.js') }}"></script>--}}
<!-- Plugins JS End -->
<!-- Theme js -->
<script src="{{ asset('assets/js/script.js') }}"></script>
<!-- Preloader JS -->
<script>
    // preloder JS
    document.addEventListener("DOMContentLoaded", function () {
        const preloader = document.querySelector(".preloder-linkzo");
        window.onload = function () {
            preloader.style.display = "none";
        };
        setTimeout(() => {
            preloader.style.display = "none";
        }, 3000);
    });
</script>
@stack('scripts')
</body>
</html>
