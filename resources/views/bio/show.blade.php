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
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --muted: #6b7280;
        }

        /* Reset و استایل‌های پایه */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-family);
            background: var(--bg-color);
            color: var(--text-color);
            min-height: 100vh;
            margin: 0;
            padding: 0;
            direction: rtl;
            text-align: center;
            line-height: 1.6;
            overflow-x: hidden;
        }

        .page-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-color);
            padding: 20px;
            position: relative;
            z-index: 1;
        }

        @if($profile->settings->background_image)
        .page-wrapper {
            background: url('{{ asset('assets/images/bio/' . $profile->settings->background_image) }}') center/cover no-repeat fixed;
        }
        @endif

        .container {
            max-width: 700px;
            width: 100%;
            padding: 2.5rem 2rem;
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(12px);
            border-radius: var(--button-radius);
            box-shadow: 0 15px 50px rgba(0,0,0,0.15);
            margin: 20px auto;
        }

        .avatar {
            width: 140px;
            height: 140px;
            border-radius: var(--button-radius);
            object-fit: cover;
            border: 4px solid rgba(255,255,255,0.6);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 2rem;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
            line-height: 1.3;
        }

        .description {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 3rem;
            line-height: 1.8;
            padding: 0 1rem;
        }

        .social-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.25rem;
            margin: 3rem 0 2rem;
        }

        .social-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 1rem 1.75rem;
            color: var(--button-text);
            border-radius: var(--button-radius);
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
            min-width: 280px;
        }

        .social-btn:hover {
            transform: translateY(-6px) scale(1.05);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        }

        .social-icon {
            width: 40px;
            height: 40px;
            object-fit: contain;
            margin-left: 0.75rem;
            transition: transform 0.3s ease;
            filter: brightness(1.15);
            background: rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            padding: 4px;
            backdrop-filter: blur(4px);
            box-shadow: inset 0 2px 8px rgba(0,0,0,0.1);
        }

        .social-btn:hover .social-icon {
            transform: scale(1.2);
        }

        .social-title {
            flex: 1;
            text-align: right;
            padding-right: 0.75rem;
        }

        /* مودال رمز */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 20px;
        }

        .modal-content {
            background: rgba(255,255,255,0.95);
            padding: 2.5rem;
            border-radius: 1.5rem;
            max-width: 450px;
            width: 100%;
            box-shadow: 0 15px 50px rgba(0,0,0,0.3);
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .modal-content h2 {
            margin-bottom: 1rem;
            font-size: 1.8rem;
        }

        .modal-content p {
            margin-bottom: 1.5rem;
            color: var(--muted);
        }

        .modal-content input {
            width: 100%;
            padding: 1rem;
            margin: 1.5rem 0;
            border: 1px solid #d1d5db;
            border-radius: 9999px;
            font-size: 1.1rem;
            text-align: center;
            font-family: var(--font-family);
        }

        .modal-content button {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: white;
            border: none;
            border-radius: 9999px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            font-family: var(--font-family);
            font-size: 1.1rem;
        }

        .modal-content button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99,102,241,0.4);
        }

        .error-message {
            color: #ef4444;
            margin-top: 1rem;
            min-height: 24px;
        }

        .blur-content {
            filter: blur(12px);
            pointer-events: none;
            user-select: none;
        }

        /* Footer */
        footer.fixed-bottom {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            border-radius: var(--button-radius) var(--button-radius) 0 0;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border-top: 1px solid rgba(255, 255, 255, 0.3);
            padding: 0.5rem 0;
            font-size: 0.875rem;
            color: var(--muted);
            text-align: center;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        footer a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
            transform: translateY(-1px);
        }

        footer span {
            color: var(--primary);
            font-size: 1.1em;
            margin: 0 4px;
        }

        /* رنگ‌های شبکه‌های اجتماعی */
        .social-btn.telegram { background: #0088cc; }
        .social-btn.instagram { background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); }
        .social-btn.whatsapp { background: #25D366; }
        .social-btn.eitaa { background: #f7941d; }
        .social-btn.rubika { background: #00a651; }
        .social-btn.x, .social-btn.twitter { background: #1da1f2; }
        .social-btn.facebook { background: #1877f2; }
        .social-btn.youtube { background: #ff0000; }
        .social-btn.linkedin { background: #007bb5; }
        .social-btn.github { background: #181616; }
        .social-btn.aparat { background: #ed145b; }
        .social-btn.bale { background: #00b1a4; }
        .social-btn.soroush { background: #ff6600; }
        .social-btn.igap { background: #009688; }
        .social-btn.default { background: var(--button-bg); }

        /* ========== ریسپانسیو برای تبلت ========== */
        @media (max-width: 1024px) {
            .container {
                max-width: 90%;
                padding: 2rem 1.5rem;
                margin: 15px auto;
            }

            h1 {
                font-size: 2.2rem;
            }

            .description {
                font-size: 1.15rem;
                margin-bottom: 2.5rem;
            }

            .social-links {
                gap: 1.1rem;
                margin: 2.5rem 0 1.5rem;
            }

            .social-btn {
                min-width: 250px;
                padding: 0.9rem 1.5rem;
                font-size: 1rem;
            }

            .avatar {
                width: 130px;
                height: 130px;
                margin-bottom: 1.8rem;
            }

            .modal-content {
                padding: 2rem;
                max-width: 400px;
            }

            footer.fixed-bottom {
                max-width: 350px;
            }
        }

        @media (max-width: 768px) {
            .container {
                max-width: 95%;
                padding: 1.8rem 1.2rem;
                border-radius: calc(var(--button-radius) - 2px);
            }

            h1 {
                font-size: 2rem;
                margin-bottom: 0.8rem;
            }

            .description {
                font-size: 1.1rem;
                margin-bottom: 2rem;
                padding: 0 0.5rem;
                line-height: 1.7;
            }

            .social-links {
                gap: 1rem;
                margin: 2rem 0 1rem;
            }

            .social-btn {
                min-width: 220px;
                padding: 0.85rem 1.3rem;
                font-size: 0.95rem;
            }

            .social-icon {
                width: 36px;
                height: 36px;
                margin-left: 0.6rem;
            }

            .avatar {
                width: 120px;
                height: 120px;
                margin-bottom: 1.5rem;
            }

            .modal-content {
                padding: 1.8rem;
                max-width: 350px;
            }

            .modal-content h2 {
                font-size: 1.6rem;
            }

            .modal-content p {
                font-size: 0.95rem;
            }

            .modal-content input,
            .modal-content button {
                padding: 0.9rem;
                font-size: 1rem;
            }

            footer.fixed-bottom {
                max-width: 300px;
                font-size: 0.8rem;
                padding: 0.4rem 0;
            }
        }

        /* ========== ریسپانسیو برای موبایل ========== */
        @media (max-width: 576px) {
            .page-wrapper {
                padding: 15px;
                align-items: flex-start;
                padding-top: 30px;
                padding-bottom: 60px;
            }

            .container {
                width: 100%;
                max-width: 100%;
                padding: 1.5rem 1rem;
                margin: 0;
                border-radius: calc(var(--button-radius) - 4px);
                backdrop-filter: blur(8px);
            }

            h1 {
                font-size: 1.8rem;
                margin-bottom: 0.7rem;
            }

            .description {
                font-size: 1rem;
                margin-bottom: 1.8rem;
                padding: 0;
                line-height: 1.6;
            }

            .social-links {
                flex-direction: column;
                align-items: center;
                gap: 0.9rem;
                margin: 1.8rem 0 1rem;
            }

            .social-btn {
                width: 100%;
                min-width: auto;
                padding: 0.9rem 1rem;
                font-size: 0.9rem;
                justify-content: flex-start;
            }

            .social-icon {
                width: 34px;
                height: 34px;
                margin-left: 0.5rem;
            }

            .social-title {
                padding-right: 0.5rem;
                font-size: 0.9rem;
            }

            .avatar {
                width: 110px;
                height: 110px;
                margin-bottom: 1.3rem;
                border-width: 3px;
            }

            .modal-overlay {
                padding: 15px;
            }

            .modal-content {
                padding: 1.5rem;
                max-width: 100%;
                border-radius: 1rem;
            }

            .modal-content h2 {
                font-size: 1.4rem;
                margin-bottom: 0.8rem;
            }

            .modal-content p {
                font-size: 0.9rem;
                margin-bottom: 1rem;
            }

            .modal-content input,
            .modal-content button {
                padding: 0.8rem;
                font-size: 0.95rem;
                margin: 1rem 0;
            }

            footer.fixed-bottom {
                max-width: 100%;
                width: 100%;
                border-radius: 0;
                font-size: 0.75rem;
                padding: 0.35rem 0;
                bottom: 0;
                left: 0;
                right: 0;
            }

            /* بهبود hover روی موبایل */
            .social-btn:hover {
                transform: translateY(-3px) scale(1.02);
            }
        }

        /* موبایل‌های بسیار کوچک */
        @media (max-width: 375px) {
            h1 {
                font-size: 1.6rem;
            }

            .description {
                font-size: 0.95rem;
            }

            .social-btn {
                padding: 0.8rem 0.9rem;
                font-size: 0.85rem;
            }

            .social-icon {
                width: 32px;
                height: 32px;
            }

            .avatar {
                width: 100px;
                height: 100px;
            }

            .container {
                padding: 1.2rem 0.8rem;
            }

            footer.fixed-bottom {
                font-size: 0.7rem;
            }
        }

        /* حالت landscape موبایل */
        @media (max-height: 600px) and (orientation: landscape) {
            .page-wrapper {
                align-items: flex-start;
                padding-top: 20px;
                padding-bottom: 50px;
            }

            .container {
                padding: 1.2rem 1rem;
                margin: 10px auto;
            }

            .avatar {
                width: 90px;
                height: 90px;
                margin-bottom: 1rem;
            }

            h1 {
                font-size: 1.5rem;
                margin-bottom: 0.5rem;
            }

            .description {
                font-size: 0.9rem;
                margin-bottom: 1.5rem;
                line-height: 1.5;
            }

            .social-links {
                margin: 1.5rem 0 0.8rem;
                gap: 0.7rem;
            }

            .social-btn {
                padding: 0.7rem 0.9rem;
                font-size: 0.85rem;
            }
        }

        /* نمایش‌های با وضوح بالا */
        @media (min-width: 1440px) {
            .container {
                max-width: 800px;
            }

            h1 {
                font-size: 2.8rem;
            }

            .description {
                font-size: 1.3rem;
            }

            .social-btn {
                min-width: 300px;
                padding: 1.1rem 2rem;
            }
        }
    </style>
</head>
<body>

<div class="page-wrapper">
    <div class="container {{ $hasPassword && !$hasAccess ? 'blur-content' : '' }}" id="bio-content">
        @if(!$hasPassword || $hasAccess)
            <!-- محتوای اصلی مستقیم -->

            @php
                $hasVisibleContent = false;
            @endphp

            @foreach($profile->settings->content_blocks ?? [] as $block)
                @if(isset($block['visible']) ? (bool)$block['visible'] : false)
                    @php
                        $hasVisibleContent = true;
                    @endphp

                    @switch($block['type'])
                        @case('avatar')
                            @if($profile->avatar)
                                <div class="text-center mb-5">
                                    <img src="{{ asset('assets/images/bio/' . $profile->avatar) }}"
                                         alt="{{ $profile->title }}" class="avatar">
                                </div>
                            @endif
                            @break

                        @case('title')
                            <h1>{{ $profile->title }}</h1>
                            @break

                        @case('phone')
                            @if($profile->phone)
                                <div class="text-center mb-4" style="font-size:1.25rem; font-weight:500;">
                                    <a href="tel:{{ $profile->phone }}" style="color:var(--primary); text-decoration:none; direction:ltr;">
                                        {{ $profile->phone }}
                                        <span style="font-size:1.4rem; margin-right:4px;">📞</span>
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
                                           title="{{ $link->title }}">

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
            <div class="text-center py-5">
                <p class="text-muted fs-5">
                    هیچ محتوایی برای نمایش وجود ندارد
                </p>
            </div>
        @endif

        @else
            <div id="main-content-placeholder" class="text-center py-5">
                <p class="text-muted">در حال بارگذاری...</p>
            </div>
        @endif
    </div>
</div>

<!-- Footer -->
<footer class="fixed-bottom text-center py-2 small text-muted bg-white bg-opacity-75 backdrop-blur-sm border-top">

</footer>


@if($hasPassword && !$hasAccess)
    <div class="modal-overlay" id="passwordModal">
        <div class="modal-content">
            <h2>صفحه خصوصی</h2>
            <p>برای مشاهده {{ $profile->title }} رمز را وارد کنید</p>

            <form id="passwordForm">
                @csrf
                <input type="password" name="password" id="passwordInput" placeholder="رمز عبور" required autofocus>
                <button type="submit">تأیید</button>
                <div id="errorMessage" class="error-message"></div>
            </form>
        </div>
    </div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', async () => {
        const hasPassword = {{ $hasPassword ? 'true' : 'false' }};
        const hasAccess = {{ $hasAccess ? 'true' : 'false' }};

        // اگر رمز لازم نیست یا دسترسی داریم → محتوای اصلی را بلافاصله لود کن
        if (!hasPassword || hasAccess) {
            await loadMainContent();
        }

        const passwordForm = document.getElementById('passwordForm');
        passwordForm?.addEventListener('submit', async (e) => {
            e.preventDefault();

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
                    document.getElementById('passwordModal').style.display = 'none';
                    document.getElementById('bio-content').classList.remove('blur-content');

                    // بعد از ۱ ثانیه صفحه را رفرش کن
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    errorDiv.textContent = data.message || 'رمز عبور اشتباه است';
                }
            } catch (err) {
                errorDiv.textContent = 'خطایی رخ داد: ' + err.message;
            }
        });

        async function loadMainContent() {
            const placeholder = document.getElementById('main-content-placeholder');
            if (!placeholder) return;

            placeholder.innerHTML = '<p class="text-muted">در حال بارگذاری...</p>';

            try {
                const response = await fetch('{{ route('bio.public.content', $profile->slug) }}', {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(`خطا ${response.status}`);
                }

                const data = await response.json();

                if (data.success) {
                    placeholder.innerHTML = data.html;

                    // Force reflow برای اعمال استایل‌ها
                    void document.body.offsetHeight;
                } else {
                    placeholder.innerHTML = `<p class="text-danger">${data.message || 'خطا در بارگذاری'}</p>`;
                }
            } catch (err) {
                placeholder.innerHTML = `<p class="text-danger">خطا: ${err.message}</p>`;
            }
        }
    });
</script>

</body>
</html>
