<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Linkzo Advanced Links - Minimal Page">
    <meta name="keywords" content="linkzo, advanced links, secure link, password link, expire link">
    <title>@yield('title', 'Linkzo')</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}"/>

    <!-- Google Fonts -->
{{--    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap" rel="stylesheet">--}}

    <!-- Vendor CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/font-awesome.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/bootstrap.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/responsive.css') }}">

    <style>
        body {
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Vazirmatn', sans-serif;
        }
        .auth-card {
            max-width: 420px;
            width: 100%;
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            padding: 2rem;
            text-align: center;
        }
        .auth-card h5 {
            font-weight: 700;
            margin-bottom: 1.2rem;
            color: #212529;
        }
        .auth-card p {
            color: #6c757d;
            margin-bottom: 1rem;
        }
    </style>
    @stack('style')
</head>

<body>
<!-- فقط محتوای صفحه -->
@yield('content')

<!-- JS -->
<script src="{{ asset('assets/js/jquery-3.5.1.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/icons/feather-icon/feather.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => feather.replace());
</script>
@stack('scripts')
</body>
</html>
