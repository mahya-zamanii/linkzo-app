<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if($profile->settings->allow_index == 0)
        <meta name="robots" content="noindex, nofollow">
    @endif
    <title>{{ $profile->settings->meta_title ?? $profile->title ?? 'بیوگرافی من' }}</title>

    <!-- Favicon از آواتار -->
    @if($profile->avatar)
        <link rel="icon" type="image/png" href="{{ asset('assets/images/bio/' . $profile->avatar) }}">
    @endif

    <!-- متا تگ‌ها -->
    <meta name="description" content="{{ $profile->settings->meta_description ?? $profile->description ?? '' }}">
    <meta property="og:title" content="{{ $profile->settings->og_title ?? $profile->title ?? '' }}">
    <meta property="og:description" content="{{ $profile->settings->og_description ?? $profile->description ?? '' }}">
    @if($profile->settings->og_image)
        <meta property="og:image" content="{{ asset('assets/images/bio/' . $profile->settings->og_image) }}">
    @endif

    <!-- فونت سفارشی -->
    @if($profile->settings->custom_font_path && $profile->settings->font_family)
        <style>
            @font-face {
                font-family: '{{ $profile->settings->font_family }}';
                src: url('{{ asset('assets/images/bio/' . $profile->settings->custom_font_path) }}') format('woff2');
                font-weight: normal;
                font-style: normal;
                font-display: swap;
            }
        </style>
    @endif

    <style>
        :root {
            --bg-color: {{ $profile->settings->background_color ?? '#f8f9fa' }};
            --text-color: {{ $profile->settings->text_color ?? '#111827' }};
            --button-bg: {{ $profile->settings->button_color ?? '#6366f1' }};
            --button-text: {{ $profile->settings->button_text_color ?? '#ffffff' }};
            --button-radius: {{ $profile->settings->button_radius ?? '12px' }};
            --font-family: {{ $profile->settings->font_family ?? "'Vazirmatn', system-ui, sans-serif" }};
            --primary-light: #818cf8;
            --primary-dark: #4f46e5;
            --secondary: #f472b6;
            --accent: #2dd4bf;
            --glass: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
            --shadow-color: rgba(0, 0, 0, 0.3);
            --font-family: {{ $profile->settings->font_family ?? "'Vazirmatn', 'Segoe UI', system-ui, sans-serif" }};
            --gradient-bg: linear-gradient(135deg, var(--bg-color) 0%, #1e293b 100%);
            --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            --gradient-card: linear-gradient(135deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0.02) 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-family);
            background: var(--gradient-bg);
            color: var(--text-color);
            min-height: 100vh;
            overflow-x: hidden;
            direction: rtl;
            text-align: center;
            line-height: 1.6;
            position: relative;
        }

        /* پس‌زمینه پویا با ذرات */
        .particles-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.4;
            background: radial-gradient(circle at 20% 50%, rgba(99, 102, 241, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(45, 212, 191, 0.08) 0%, transparent 50%),
            radial-gradient(circle at 40% 80%, rgba(244, 114, 182, 0.06) 0%, transparent 50%);
        }

        /* انیمیشن‌های کلیدی */
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* استایل‌های اصلی */
        .page-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            animation: slideUp 0.8s ease-out;
        }

        @if($profile->settings->background_image)
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('{{ asset('assets/images/bio/' . $profile->settings->background_image) }}') center/cover no-repeat fixed;
            opacity: 0.75;
            z-index: -1;
            filter: blur(5px);
        }
        @endif

        .container {
            max-width: 800px;
            width: 100%;
            padding: 3rem 2.5rem;
            background: var(--gradient-card);
            backdrop-filter: blur(20px);
            border-radius: 32px;
            border: 1px solid var(--glass-border);
            box-shadow: 0 25px 60px var(--shadow-color),
            inset 0 1px 0 rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg,
            transparent,
            rgba(255,255,255,0.3),
            transparent);
        }

        /* حلقه‌های تزئینی */
        .decorative-circle {
            position: absolute;
            border-radius: 50%;
            border: 2px solid var(--glass-border);
            z-index: -1;
            animation: float 20s infinite ease-in-out;
        }

        .circle-1 {
            width: 300px;
            height: 300px;
            top: -150px;
            right: -150px;
            animation-delay: 0s;
        }

        .circle-2 {
            width: 200px;
            height: 200px;
            bottom: 40px;
            left: 10px;
            animation-delay: 5s;
            border-color: var(--accent);
            opacity: 0.5;
        }

        /* آواتار مدرن */
        .avatar-wrapper {
            position: relative;
            display: inline-block;
            margin-bottom: 2.5rem;
        }

        .avatar {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid transparent;
            background: var(--gradient-primary);
            background-clip: padding-box;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3),
            0 0 0 10px rgba(255, 255, 255, 0.05);
            position: relative;
            z-index: 2;
            animation: slideUp 0.8s ease-out 0.2s both;
        }

        .avatar-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: var(--gradient-primary);
            filter: blur(20px);
            opacity: 0.4;
            z-index: 1;
            animation: pulse 3s infinite;
        }

        /* عنوان و توضیحات */
        .title-section {
            margin-bottom: 2.5rem;
        }

        .phone-section {
            margin-bottom: 2.5rem;
        }

        h1 {
            font-size: 3.2rem;
            font-weight: 800;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #fff 0%, var(--primary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            display: inline-block;
            animation: slideUp 0.8s ease-out 0.4s both;
        }

        h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            right: 50%;
            transform: translateX(50%);
            width: 100px;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 2px;
        }

        .description {
            font-size: 1.25rem;
            opacity: 0.9;
            margin: 0 auto 2rem;
            max-width: 600px;
            line-height: 1.8;
            background: rgba(255, 255, 255, 0.05);
            padding: 1.5rem;
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
            animation: slideUp 0.8s ease-out 0.6s both;
        }

        /* لینک‌های شبکه‌های اجتماعی */
        .social-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin: 3rem 0;
            animation: slideUp 0.8s ease-out 0.8s both;
        }

        .social-btn {
            display: flex;
            align-items: center;
            padding: 1.25rem 1.75rem;
            color: white;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
        }

        .social-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: 0.5s;
        }

        .social-btn:hover {
            transform: translateY(-8px) scale(1.03);
            border-color: rgba(255, 255, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .social-btn:hover::before {
            left: 100%;
        }

        .social-icon {
            width: 44px;
            height: 44px;
            object-fit: contain;
            margin-left: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 12px;
            padding: 8px;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .social-btn:hover .social-icon {
            transform: scale(1.15) rotate(10deg);
            background: rgba(255, 255, 255, 0.7);
        }

        .social-title {
            flex: 1;
            text-align: right;
            padding-right: 1rem;
            position: relative;
            z-index: 1;
        }

        /* رنگ‌های شبکه‌های اجتماعی با جلوه‌های جدید */
        .social-btn.telegram { background: linear-gradient(135deg, #0088cc, #00b3ff); }
        .social-btn.instagram { background: linear-gradient(135deg, #f09433, #dc2743, #bc1888); }
        .social-btn.whatsapp { background: linear-gradient(135deg, #25D366, #128C7E); }
        .social-btn.eitaa { background: linear-gradient(135deg, #f7941d, #e76b1c); }
        .social-btn.rubika { background: linear-gradient(135deg, #00a651, #008c42); }
        .social-btn.x { background: linear-gradient(135deg, #1da1f2, #0d8bd9); }
        .social-btn.facebook { background: linear-gradient(135deg, #1877f2, #0d5dbd); }
        .social-btn.youtube { background: linear-gradient(135deg, #ff0000, #cc0000); }
        .social-btn.linkedin { background: linear-gradient(135deg, #007bb5, #005983); }
        .social-btn.github { background: linear-gradient(135deg, #181616, #000000); }
        .social-btn.aparat { background: linear-gradient(135deg, #ed145b, #c4114d); }
        .social-btn.bale { background: linear-gradient(135deg, #00b1a4, #008c80); }
        .social-btn.soroush { background: linear-gradient(135deg, #ff6600, #cc5200); }
        .social-btn.igap { background: linear-gradient(135deg, #009688, #00796b); }
        .social-btn.default { background: var(--gradient-primary); }

        /* استایل‌های ریسپانسیو */
        @media (max-width: 1024px) {
            h1 { font-size: 2.8rem; }
            .container { padding: 2.5rem 2rem; }
            .social-links { grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); }
        }

        @media (max-width: 768px) {
            h1 { font-size: 2.4rem; }
            .description { font-size: 1.15rem; padding: 1.25rem; }
            .container { padding: 2rem 1.5rem; border-radius: 24px; }
            .avatar { width: 140px; height: 140px; }
            .social-links { grid-template-columns: 1fr; gap: 1rem; }
            .social-btn { padding: 1.1rem 1.5rem; }
        }

        @media (max-width: 576px) {
            .page-wrapper { padding: 15px; }
            h1 { font-size: 2rem; }
            .description { font-size: 1.05rem; padding: 1rem; }
            .container { padding: 1.8rem 1.2rem; border-radius: 20px; }
            .avatar { width: 120px; height: 120px; }
            .social-btn { padding: 1rem 1.25rem; font-size: 1rem; }
            .social-icon { width: 38px; height: 38px; }
        }

        /* Footer شیک */
        footer.fixed-bottom {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 1rem 0;
            max-width: 400px;
            margin: 0 auto;
            border-radius: var(--button-radius) var(--button-radius) 0 0;
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(20px);
            border-top: 1px solid var(--glass-border);
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
            text-align: center;
            animation: slideUp 0.8s ease-out 1s both;
        }

        .footer-content {
            max-width: 400px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        footer a {
            color: var(--primary-light);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
        }

        footer a:hover {
            color: white;
            background: rgba(99, 102, 241, 0.2);
            transform: translateY(-2px);
        }

        footer a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            right: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }

        footer a:hover::after {
            width: 100%;
            left: 0;
        }

        .heart {
            color: #ff6b6b;
            animation: pulse 1.5s infinite;
            display: inline-block;
        }

        /* مودال رمز شیک */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.85);
            backdrop-filter: blur(15px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            animation: slideUp 0.5s ease-out;
        }

        .modal-content {
            background: var(--gradient-card);
            padding: 3rem 2.5rem;
            border-radius: 28px;
            max-width: 450px;
            width: 90%;
            box-shadow: 0 30px 80px rgba(0,0,0,0.5);
            text-align: center;
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            animation: slideUp 0.6s ease-out 0.2s both;
        }

        .modal-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            animation: pulse 2s infinite;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }

        .modal-content h2 {
            margin-bottom: 1rem;
            font-size: 1.8rem;
            background: linear-gradient(135deg, #fff 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .modal-content p {
            margin-bottom: 1.5rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .modal-content input {
            width: 100%;
            padding: 1.1rem;
            margin: 1.5rem 0;
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            font-size: 1.1rem;
            text-align: center;
            background: rgba(255, 255, 255, 0.05);
            color: white;
            font-family: var(--font-family);
            transition: all 0.3s ease;
        }

        .modal-content input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
            background: rgba(255, 255, 255, 0.08);
        }

        .modal-content button {
            width: 100%;
            padding: 1.1rem;
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: 16px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: var(--font-family);
            position: relative;
            overflow: hidden;
        }

        .modal-content button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(99,102,241,0.4);
        }

        .error-message {
            color: #f87171;
            margin-top: 1rem;
            min-height: 24px;
            animation: slideInRight 0.3s ease-out;
        }

        .blur-content {
            filter: blur(15px) brightness(0.8);
            pointer-events: none;
            user-select: none;
            transition: all 0.5s ease;
        }

        /* انیمیشن بارگذاری */
        .loading-placeholder {
            text-align: center;
            padding: 3rem;
        }

        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255,255,255,0.1);
            border-top-color: var(--primary);
            border-radius: 50%;
            margin: 0 auto 2rem;
            animation: rotate 1s linear infinite;
        }

        /* افکت‌های تعاملی */
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: scale(0);
            animation: ripple 0.6s linear;
        }

        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /* ترانزیشن صفحه */
        .page-transition {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--gradient-bg);
            z-index: 10000;
            transform: translateY(100%);
            animation: pageEnter 1s ease-out forwards;
        }

        @keyframes pageEnter {
            to {
                transform: translateY(0);
            }
        }

        .phone {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--text-color);
            text-decoration: none;
            background: rgba(255,255,255,0.08);
            padding: 1rem 2rem;
            border-radius: var(--button-radius);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
            transition: all 0.4s ease;
        }
    </style>
</head>
<body>
<!-- ترانزیشن اولیه -->
<div class="page-transition"></div>

<!-- پس‌زمینه پویا -->
<div class="particles-background"></div>

<!-- حلقه‌های تزئینی -->
<div class="decorative-circle circle-1"></div>
<div class="decorative-circle circle-2"></div>

<div class="page-wrapper">
    <div class="container {{ $hasPassword && !$hasAccess ? 'blur-content' : '' }}" id="bio-content">
        @if(!$hasPassword || $hasAccess)
            <!-- محتوای اصلی -->
            @php
                $hasVisibleContent = false;
            @endphp

            @foreach($profile->settings->content_blocks ?? [] as $block)
                @if(isset($block['visible']) ? (bool)$block['visible'] : false)
                    @php $hasVisibleContent = true; @endphp

                    @switch($block['type'])
                        @case('avatar')
                            @if($profile->avatar)
                                <div class="avatar-wrapper">
                                    <div class="avatar-glow"></div>
                                    <img src="{{ asset('assets/images/bio/' . $profile->avatar) }}"
                                         alt="{{ $profile->title }}" class="avatar">
                                </div>
                            @endif
                            @break

                        @case('title')
                            <div class="title-section">
                                <h1>{{ $profile->title }}</h1>
                            </div>
                            @break

                        @case('phone')
                            @if($profile->phone)
                                <div class="phone-section text-center mb-5"
                                     style="animation: slideUp 0.8s ease-out 0.5s both;">
                                    <a href="tel:{{ $profile->phone }}"
                                       class="d-inline-flex align-items-center gap-3 phone-link phone"
                                       onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.3)'"
                                       onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'">

                                        <span style="animation: pulse 2s infinite;">تلفن: </span>
                                        <span style="direction: ltr; letter-spacing: 1px;">{{ $profile->phone }}</span>
                                    </a>
                                </div>
                            @endif
                            @break

                        @case('description')
                            @if($profile->description)
                                <p class="description">{{ $profile->description }}</p>
                            @endif
                            @break

                        @case('social_links')
                            @if($profile->links->where('is_active', 1)->isNotEmpty())
                                <div class="social-links">
                                    @foreach($profile->links->where('is_active', 1)->sortBy('sort_order') as $link)
                                        @php
                                            $iconPath = $link->icon
                                                ? asset('assets/images/icons/' . $link->icon)
                                                : asset('assets/images/icons/default.png');
                                            $linkUrl = $link->short_code
                                                ? route('bio.links.redirect', $link->short_code)
                                                : $link->url;
                                            $networkClass = $link->icon ? explode('.', $link->icon)[0] : 'default';
                                        @endphp
                                        <a href="{{ $linkUrl }}"
                                           class="social-btn {{ $networkClass }}"
                                           target="_blank"
                                           title="{{ $link->title }}"
                                           onclick="createRipple(event)">
                                            <img src="{{ $iconPath }}"
                                                 alt="{{ $link->title }}"
                                                 class="social-icon">
                                            <span class="social-title">{{ $link->title }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                            @break
                    @endswitch
                @endif
            @endforeach

            @if(!$hasVisibleContent)
                <div class="loading-placeholder">
                    <div class="loading-spinner"></div>
                    <p class="text-muted">هیچ محتوایی برای نمایش وجود ندارد</p>
                </div>
            @endif

        @else
            <div id="main-content-placeholder" class="loading-placeholder">
                <div class="loading-spinner"></div>
                <p class="text-muted">در حال بارگذاری...</p>
            </div>
        @endif
    </div>
</div>

<!-- Footer -->
<footer class="fixed-bottom">
    <div class="footer-content">

    </div>
</footer>

@if($hasPassword && !$hasAccess)
    <div class="modal-overlay" id="passwordModal">
        <div class="modal-content">
            <div class="modal-icon">🔒</div>
            <h2>صفحه خصوصی</h2>
            <p>برای مشاهده {{ $profile->title }} رمز را وارد کنید</p>
            <form id="passwordForm">
                @csrf
                <input type="password" name="password" id="passwordInput" placeholder="رمز عبور" required autofocus>
                <button type="submit" onclick="createRipple(event)">تأیید و مشاهده</button>
                <div id="errorMessage" class="error-message"></div>
            </form>
        </div>
    </div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', async () => {
        // پنهان کردن ترانزیشن اولیه
        setTimeout(() => {
            const transition = document.querySelector('.page-transition');
            if (transition) {
                transition.style.opacity = '0';
                setTimeout(() => transition.remove(), 500);
            }
        }, 800);

        // ایجاد افکت ripple
        window.createRipple = function(event) {
            const btn = event.currentTarget;
            const circle = document.createElement("span");
            const diameter = Math.max(btn.clientWidth, btn.clientHeight);
            const radius = diameter / 2;

            circle.style.width = circle.style.height = `${diameter}px`;
            circle.style.left = `${event.clientX - btn.getBoundingClientRect().left - radius}px`;
            circle.style.top = `${event.clientY - btn.getBoundingClientRect().top - radius}px`;
            circle.classList.add("ripple");

            const ripple = btn.getElementsByClassName("ripple")[0];
            if (ripple) ripple.remove();

            btn.appendChild(circle);
        };

        // انیمیشن‌های اسکرول
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // اعمال انیمیشن به المان‌ها
        document.querySelectorAll('.social-btn, .description').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // لاگین رمز
        const hasPassword = {{ $hasPassword ? 'true' : 'false' }};
        const hasAccess = {{ $hasAccess ? 'true' : 'false' }};

        if (!hasPassword || hasAccess) {
            await loadMainContent();
        }

        const passwordForm = document.getElementById('passwordForm');
        passwordForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            createRipple(e);

            const password = document.getElementById('passwordInput').value;
            const errorDiv = document.getElementById('errorMessage');
            errorDiv.textContent = '';

            try {
                const response = await fetch('{{ route('bio.public.access', $profile->slug) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ password })
                });

                const data = await response.json();

                if (data.success) {
                    // انیمیشن خروج مودال
                    const modal = document.getElementById('passwordModal');
                    modal.style.opacity = '0';
                    modal.style.transform = 'scale(0.9)';

                    setTimeout(() => {
                        modal.style.display = 'none';
                        document.getElementById('bio-content').classList.remove('blur-content');

                        // رفرش صفحه با انیمیشن
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    }, 300);
                } else {
                    errorDiv.textContent = data.message || 'رمز عبور اشتباه است';
                    // لرزش input
                    const input = document.getElementById('passwordInput');
                    input.style.animation = 'shake 0.5s';
                    setTimeout(() => input.style.animation = '', 500);
                }
            } catch (err) {
                errorDiv.textContent = 'خطایی رخ داد: ' + err.message;
            }
        });

        async function loadMainContent() {
            const placeholder = document.getElementById('main-content-placeholder');
            if (!placeholder) return;

            try {
                const response = await fetch('{{ route('bio.public.content', $profile->slug) }}', {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) throw new Error(`خطا ${response.status}`);
                const data = await response.json();

                if (data.success) {
                    placeholder.style.opacity = '0';
                    setTimeout(() => {
                        placeholder.innerHTML = data.html;
                        // اعمال انیمیشن به محتوای جدید
                        setTimeout(() => {
                            document.querySelectorAll('.social-btn, .description').forEach(el => {
                                observer.observe(el);
                            });
                        }, 100);
                    }, 300);
                } else {
                    placeholder.innerHTML = `<p class="error-message">${data.message || 'خطا در بارگذاری'}</p>`;
                }
            } catch (err) {
                placeholder.innerHTML = `<p class="error-message">خطا: ${err.message}</p>`;
            }
        }

        // انیمیشن shake برای خطاها
        const style = document.createElement('style');
        style.textContent = `
                @keyframes shake {
                    0%, 100% { transform: translateX(0); }
                    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
                    20%, 40%, 60%, 80% { transform: translateX(5px); }
                }
            `;
        document.head.appendChild(style);
    });
</script>
</body>
</html>
