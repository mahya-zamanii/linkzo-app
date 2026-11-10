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

    <!-- شاهکار طراحی ۲۰۲۵ -->
    <style>
        /* متغیرهای ریشه با تنظیمات بک‌اند */
        :root {
            --bg-color: {{ $profile->settings->background_color ?? '#f8f9fa' }};
            --text-color: {{ $profile->settings->text_color ?? '#111827' }};
            --button-bg: {{ $profile->settings->button_color ?? '#6366f1' }};
            --button-text: {{ $profile->settings->button_text_color ?? '#ffffff' }};
            --button-radius: {{ $profile->settings->button_radius ?? '12px' }};
            --font-family: {{ $profile->settings->font_family ?? "'Vazirmatn', system-ui, sans-serif" }};

            /* رنگ‌های مدرن ۲۰۲۵ */
            --primary-gradient: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #d946ef 100%);
            --secondary-gradient: linear-gradient(135deg, #f472b6 0%, #fb7185 100%);
            --accent-gradient: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 100%);
            --light-gradient: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.85) 100%);
            --glass-effect: rgba(255, 255, 255, 0.25);
            --glass-border: rgba(255, 255, 255, 0.4);
            --shadow-soft: 0 8px 32px rgba(0, 0, 0, 0.08);
            --shadow-medium: 0 20px 60px rgba(0, 0, 0, 0.12);
            --shadow-hard: 0 35px 90px rgba(0, 0, 0, 0.2);
            --animation-timing: cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Reset و پایه */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            font-size: 16px;
        }

        body {
            font-family: var(--font-family);
            background: var(--bg-color);
            color: var(--text-color);
            min-height: 100vh;
            overflow-x: hidden;
            direction: rtl;
            text-align: center;
            line-height: 1.6;
            position: relative;
        }

        /* پس‌زمینه اصلی - بر اساس تنظیمات بک‌اند */
        @if($profile->settings->background_image)
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('{{ asset('assets/images/bio/' . $profile->settings->background_image) }}') center/cover no-repeat fixed;
            /*z-index: -3;*/
            opacity: 0.4;
        }

        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg,
            rgba(255, 255, 255, 0.92) 0%,
            rgba(255, 255, 255, 0.88) 50%,
            rgba(255, 255, 255, 0.94) 100%);
            z-index: -2;
            backdrop-filter: blur(10px);
        }
        @endif

        /* انیمیشن‌های مدرن ۲۰۲۵ */
        @keyframes float3d {
            0%, 100% {
                transform: translateY(0) rotateX(0) rotateY(0);
            }
            33% {
                transform: translateY(-15px) rotateX(5deg) rotateY(5deg);
            }
            66% {
                transform: translateY(10px) rotateX(-5deg) rotateY(-5deg);
            }
        }

        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }

        @keyframes morph {
            0%, 100% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
            50% { border-radius: 30% 60% 70% 40% / 50% 60% 30% 60%; }
        }

        @keyframes slideUpFade {
            from {
                opacity: 0;
                transform: translateY(40px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes pulseSoft {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }

        @keyframes rotateSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes gradientFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes particleFloat {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(20px, -20px) rotate(90deg); }
            50% { transform: translate(0, -40px) rotate(180deg); }
            75% { transform: translate(-20px, -20px) rotate(270deg); }
        }

        /* ذرات شناور در پس‌زمینه */
        .particles-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            background: var(--primary-gradient);
            border-radius: 50%;
            opacity: 1;
            filter: blur(3px);
            animation: particleFloat 20s infinite linear;
        }

        .particle:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
            background: var(--secondary-gradient);
        }

        .particle:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 20%;
            right: 15%;
            animation-delay: 5s;
        }

        .particle:nth-child(3) {
            width: 60px;
            height: 60px;
            bottom: 30%;
            left: 20%;
            animation-delay: 10s;
            background: var(--accent-gradient);
        }

        .particle:nth-child(4) {
            width: 100px;
            height: 100px;
            bottom: 10%;
            right: 10%;
            animation-delay: 15s;
        }

        /* استایل‌های اصلی */
        .page-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 20px;
            position: relative;
            animation: slideUpFade 1.2s var(--animation-timing);
        }

        /* کانتینر شیشه‌ای مدرن */
        .bio-container {
            max-width: 900px;
            width: 100%;
            padding: 2.5rem 2.5rem;
            background: var(--light-gradient);
            backdrop-filter: blur(40px) saturate(200%);
            border-radius: 48px;
            border: 1.5px solid var(--glass-border);
            box-shadow:
                var(--shadow-hard),
                inset 0 1px 0 rgba(255, 255, 255, 0.6),
                inset 0 -1px 0 rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
            z-index: 2;
        }

        /* حاشیه درخشان */
        .bio-container::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            border-radius: 50px;
            background: var(--primary-gradient);
            z-index: -1;
            opacity: 0.4;
            filter: blur(15px);
            animation: gradientFlow 6s ease infinite;
            background-size: 200% 200%;
        }

        /* الگوی هندسی */
        .geo-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(circle at 25% 25%, rgba(99, 102, 241, 0.03) 2px, transparent 2px),
                radial-gradient(circle at 75% 75%, rgba(139, 92, 246, 0.03) 2px, transparent 2px);
            background-size: 80px 80px;
            opacity: 0.4;
            z-index: 0;
        }

        /* آواتار مدرن ۲۰۲۵ */
        .avatar-section {
            position: relative;
            margin-bottom: 2.5rem;
            display: inline-block;
            perspective: 1000px;
        }

        .phone-section {
            position: relative;
            margin-bottom: 2.5rem;
            display: inline-block;
            perspective: 1000px;
        }

        .avatar-wrapper {
            position: relative;
            width: 200px;
            height: 200px;
            margin: 0 auto;
        }

        .avatar {
            width: 92%;
            height: 92%;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid transparent;
            background: var(--light-gradient) padding-box,
            var(--primary-gradient) border-box;
            box-shadow:
                var(--shadow-medium),
                0 0 60px rgba(99, 102, 241, 0.2),
                inset 0 0 40px rgba(255, 255, 255, 0.5);
            position: relative;
            z-index: 2;
            animation: morph 8s ease-in-out infinite, float3d 6s ease-in-out infinite;
            transition: all 0.5s var(--animation-timing);
        }

        .avatar:hover {
            transform: scale(1.05) rotateY(15deg);
            box-shadow:
                0 30px 80px rgba(99, 102, 241, 0.3),
                0 0 80px rgba(99, 102, 241, 0.2);
        }

        .avatar-ring {
            position: absolute;
            top: -15px;
            left: -15px;
            right: -15px;
            bottom: -15px;
            border: 3px dashed transparent;
            border-radius: 50%;
            background: var(--primary-gradient) border-box;
            mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
            mask-composite: exclude;
            animation: rotateSlow 20s linear infinite;
            z-index: 1;
        }

        .avatar-glow {
            position: absolute;
            top: -30px;
            left: -30px;
            right: -30px;
            bottom: -30px;
            background: var(--primary-gradient);
            border-radius: 50%;
            filter: blur(40px);
            opacity: 0.25;
            z-index: 0;
            animation: pulseSoft 4s ease-in-out infinite;
        }

        /* عنوان و زیرعنوان */
        .title-section {
            margin-bottom: 2.5rem;
            position: relative;
        }

        .main-title {
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: 0.5rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
            letter-spacing: -0.5px;
            position: relative;
            display: inline-block;
            animation: slideUpFade 0.8s var(--animation-timing) 0.2s both;
        }

        .main-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            right: 50%;
            transform: translateX(50%);
            width: 120px;
            height: 4px;
            background: var(--primary-gradient);
            border-radius: 2px;
            animation: shimmer 3s infinite linear;
            background-size: 200% auto;
        }

        /* توضیحات */
        .description-box {
            max-width: 700px;
            margin: 0 auto 2.5rem;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-soft);
            position: relative;
            animation: slideUpFade 0.8s var(--animation-timing) 0.4s both;
        }

        .description-text {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--text-color);
            opacity: 0.9;
            font-weight: 400;
        }

        /* دکمه‌های شبکه‌های اجتماعی - شبکه مدرن */
        .social-network {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.8rem;
            margin: 1.5rem 0 2.5rem;
            animation: slideUpFade 0.8s var(--animation-timing) 0.6s both;
        }

        .social-node {
            position: relative;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: var(--button-radius);
            padding: 1.5rem 1.7rem;
            text-decoration: none;
            color: var(--text-color);
            transition: all 0.4s var(--animation-timing);
            border: 1.5px solid var(--glass-border);
            box-shadow: var(--shadow-soft);
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .social-node::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--primary-gradient);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 0;
        }

        .social-node:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: var(--shadow-hard);
            border-color: transparent;
            color: var(--button-text);
        }

        .social-node:hover::before {
            opacity: 1;
        }

        .social-node:hover .node-icon {
            transform: scale(1.15) rotate(10deg);
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .social-node:hover .node-title {
            transform: translateX(-5px);
        }

        .node-icon {
            width: 56px;
            height: 56px;
            object-fit: contain;
            margin-left: 1.5rem;
            transition: all 0.4s var(--animation-timing);
            background: rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            padding: 10px;
            border: 1.5px solid var(--glass-border);
            position: relative;
            z-index: 1;
        }

        .node-content {
            flex: 1;
            text-align: right;
            position: relative;
            z-index: 1;
        }

        .node-title {
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: 0.3rem;
            transition: transform 0.3s ease;
        }

        .node-subtitle {
            font-size: 0.9rem;
            opacity: 0.7;
            font-weight: 400;
        }

        /* رنگ‌های شبکه‌های اجتماعی */
        .telegram { background: linear-gradient(135deg, rgba(0, 136, 204, 0.1), rgba(0, 179, 255, 0.1)); }
        .instagram { background: linear-gradient(135deg, rgba(225, 48, 108, 0.1), rgba(253, 29, 29, 0.1)); }
        .whatsapp { background: linear-gradient(135deg, rgba(37, 211, 102, 0.1), rgba(18, 140, 126, 0.1)); }
        .eitaa { background: linear-gradient(135deg, rgba(247, 148, 29, 0.1), rgba(231, 107, 28, 0.1)); }
        .rubika { background: linear-gradient(135deg, rgba(0, 166, 81, 0.1), rgba(0, 140, 66, 0.1)); }
        .x { background: linear-gradient(135deg, rgba(29, 161, 242, 0.1), rgba(13, 139, 217, 0.1)); }
        .facebook { background: linear-gradient(135deg, rgba(24, 119, 242, 0.1), rgba(13, 93, 189, 0.1)); }
        .youtube { background: linear-gradient(135deg, rgba(255, 0, 0, 0.1), rgba(204, 0, 0, 0.1)); }
        .linkedin { background: linear-gradient(135deg, rgba(0, 123, 181, 0.1), rgba(0, 89, 131, 0.1)); }
        .github { background: linear-gradient(135deg, rgba(24, 22, 22, 0.1), rgba(0, 0, 0, 0.1)); }
        .aparat { background: linear-gradient(135deg, rgba(237, 20, 91, 0.1), rgba(196, 17, 77, 0.1)); }
        .bale { background: linear-gradient(135deg, rgba(0, 177, 164, 0.1), rgba(0, 140, 128, 0.1)); }
        .soroush { background: linear-gradient(135deg, rgba(255, 102, 0, 0.1), rgba(204, 82, 0, 0.1)); }
        .igap { background: linear-gradient(135deg, rgba(0, 150, 136, 0.1), rgba(0, 121, 107, 0.1)); }
        .default { background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1)); }

        /* Footer مدرن */
        .modern-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 1rem 0;
            max-width: 400px;
            margin: 0 auto;
            border-radius: var(--button-radius) var(--button-radius) 0 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(30px);
            border-top: 1px solid var(--glass-border);
            font-size: 0.95rem;
            color: var(--text-color);
            text-align: center;
            animation: slideUpFade 0.8s var(--animation-timing) 0.8s both;
        }

        .footer-content {
            max-width: 400px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
        }

        .modern-footer a {
            color: var(--button-bg);
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s var(--animation-timing);
            position: relative;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            background: rgba(99, 102, 241, 0.1);
        }

        .modern-footer a:hover {
            background: var(--primary-gradient);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
        }

        .animated-heart {
            color: #ff6b8b;
            animation: pulseSoft 1.5s ease-in-out infinite;
            display: inline-block;
            margin: 0 6px;
        }

        /* مودال رمز مدرن */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(30px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            animation: slideUpFade 0.5s var(--animation-timing);
        }

        .modal-card {
            background: var(--light-gradient);
            backdrop-filter: blur(40px);
            padding: 4rem 3.5rem;
            border-radius: 40px;
            max-width: 500px;
            width: 90%;
            box-shadow: var(--shadow-hard);
            text-align: center;
            border: 1.5px solid var(--glass-border);
            position: relative;
            overflow: hidden;
            animation: slideUpFade 0.6s var(--animation-timing) 0.2s both;
        }

        .modal-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--primary-gradient);
            background-size: 200% auto;
            animation: shimmer 3s infinite linear;
        }

        .modal-icon {
            font-size: 5rem;
            margin-bottom: 1.5rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
            filter: drop-shadow(0 10px 20px rgba(99, 102, 241, 0.2));
        }

        .modal-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .modal-text {
            font-size: 1.2rem;
            color: var(--text-color);
            opacity: 0.8;
            margin-bottom: 2.5rem;
        }

        .modal-input {
            width: 100%;
            padding: 1.3rem 2rem;
            margin: 1.5rem 0;
            border: 2px solid var(--glass-border);
            border-radius: 25px;
            font-size: 1.2rem;
            text-align: center;
            background: rgba(255, 255, 255, 0.7);
            color: var(--text-color);
            font-family: var(--font-family);
            transition: all 0.3s var(--animation-timing);
        }

        .modal-input:focus {
            outline: none;
            border-color: var(--button-bg);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            background: white;
        }

        .modal-button {
            width: 100%;
            padding: 1.3rem;
            background: var(--primary-gradient);
            color: white;
            border: none;
            border-radius: 25px;
            font-weight: 700;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s var(--animation-timing);
            font-family: var(--font-family);
            position: relative;
            overflow: hidden;
        }

        .modal-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.3);
        }

        .error-message {
            color: #ff4757;
            margin-top: 1rem;
            min-height: 24px;
            font-weight: 500;
            animation: slideUpFade 0.3s var(--animation-timing);
        }

        .blur-content {
            filter: blur(20px) brightness(0.9);
            pointer-events: none;
            user-select: none;
            transition: all 0.6s var(--animation-timing);
        }

        .phone {
            font-size: 1.35rem;
            font-weight: 700;
            color: white;
            background: var(--primary-gradient);
            padding: 1.2rem 2.5rem;
            border-radius: var(--button-radius);
            text-decoration: none;
            box-shadow: var(--shadow-medium);
            border: 2px solid rgba(255,255,255,0.25);
            backdrop-filter: blur(12px);
            transition: all 0.4s var(--animation-timing);
            position: relative;
            overflow: hidden;
        }

        .phone-ifect {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 3s infinite linear;
            pointer-events: none;
        }

        /* ریسپانسیو */
        @media (max-width: 1200px) {
            .main-title { font-size: 3.4rem; }
            .bio-container { padding: 3.5rem 3rem; }
            .social-network { grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
            .avatar-wrapper { width: 180px; height: 180px; }
        }

        @media (max-width: 768px) {
            .main-title { font-size: 2.8rem; }
            .description-box { padding: 2rem; }
            .description-text { font-size: 1.2rem; }
            .bio-container {
                padding: 3rem 2rem;
                border-radius: 40px;
            }
            .avatar-wrapper { width: 160px; height: 160px; }
            .social-network { grid-template-columns: 1fr; gap: 1.5rem; }
            .modal-card { padding: 3rem 2rem; }
        }

        @media (max-width: 576px) {
            .page-wrapper { padding: 20px 15px; }
            .main-title { font-size: 2.4rem; }
            .description-box {
                padding: 1.8rem;
                border-radius: 25px;
            }
            .description-text { font-size: 1.1rem; }
            .bio-container {
                padding: 2.5rem 1.8rem;
                border-radius: 35px;
            }
            .avatar-wrapper { width: 140px; height: 140px; }
            .social-node { padding: 1.5rem 1.8rem; }
            .node-icon {
                width: 48px;
                height: 48px;
                margin-left: 1rem;
            }
            .modal-card {
                padding: 2.5rem 1.8rem;
                border-radius: 35px;
            }
            .modal-title { font-size: 2rem; }
            .modern-footer { padding: 1.2rem 0; font-size: 0.9rem; }
        }

        @media (max-width: 400px) {
            .main-title { font-size: 2rem; }
            .description-box { padding: 1.5rem; }
            .bio-container { padding: 2rem 1.5rem; }
            .social-node { padding: 1.3rem 1.5rem; }
            .modal-card { padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>
<!-- ذرات شناور -->
<div class="particles-container">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
</div>

<div class="page-wrapper">
    <div class="bio-container {{ $hasPassword && !$hasAccess ? 'blur-content' : '' }}" id="bio-content">
        <!-- الگوی هندسی -->
        <div class="geo-pattern"></div>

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
                                <div class="avatar-section">
                                    <div class="avatar-glow"></div>
                                    <div class="avatar-wrapper">
                                        <div class="avatar-ring"></div>
                                        <img src="{{ asset('assets/images/bio/' . $profile->avatar) }}"
                                             alt="{{ $profile->title }}" class="avatar">
                                    </div>
                                </div>
                            @endif
                            @break

                        @case('title')
                            <div class="title-section">
                                <h1 class="main-title">{{ $profile->title }}</h1>
                            </div>
                            @break

                        @case('phone')
                            @if($profile->phone)
                                <div class="phone-section text-center"
                                     style="animation: slideUpFade 0.9s var(--animation-timing) 0.5s both;">
                                    <a href="tel:{{ $profile->phone }}"
                                       class="phone-pill d-inline-flex align-items-center justify-content-center gap-3 phone"
                                       onmouseover="this.style.transform='translateY(-6px) scale(1.04)'; this.style.boxShadow='0 25px 70px rgba(99,102,241,0.4)'"
                                       onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='var(--shadow-medium)'">

                                        <span style="animation: pulseSoft 2.2s infinite;">تلفن: </span>
                                        <span style="direction: ltr; letter-spacing: 1.2px; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">
                                            {{ $profile->phone }}
                                        </span>

                                        <!-- افکت shimmer داخلی -->
                                        <span class="phone-ifect"></span>
                                    </a>
                                </div>
                            @endif
                            @break

                        @case('description')
                            @if($profile->description)
                                <div class="description-box">
                                    <p class="description-text">{{ $profile->description }}</p>
                                </div>
                            @endif
                            @break

                        @case('social_links')
                            @if($profile->links->where('is_active', 1)->isNotEmpty())
                                <div class="social-network">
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
                                           class="social-node {{ $networkClass }}"
                                           target="_blank"
                                           title="{{ $link->title }}"
                                           onclick="createRippleEffect(event)">
                                            <img src="{{ $iconPath }}"
                                                 alt="{{ $link->title }}"
                                                 class="node-icon">
                                            <div class="node-content">
                                                <div class="node-title">{{ $link->title }}</div>
                                                <div class="node-subtitle">مشاهده پروفایل</div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                            @break
                    @endswitch
                @endif
            @endforeach

            @if(!$hasVisibleContent)
                <div class="empty-state">
                    <div class="empty-icon">✨</div>
                    <h3 style="margin: 1.5rem 0; color: var(--text-color);">هیچ محتوایی برای نمایش وجود ندارد</h3>
                    <p style="color: var(--text-color); opacity: 0.7;">لطفاً محتوا را در پنل مدیریت اضافه کنید</p>
                </div>
            @endif

        @else
            <div id="main-content-placeholder" class="loading-state">
                <div class="loading-spinner"></div>
                <p style="margin-top: 2rem; color: var(--text-color); opacity: 0.8;">در حال بارگذاری...</p>
            </div>
        @endif
    </div>
</div>

<!-- Footer -->
<footer class="modern-footer">
    <div class="footer-content">

    </div>
</footer>

@if($hasPassword && !$hasAccess)
    <div class="modal-overlay" id="passwordModal">
        <div class="modal-card">
            <div class="modal-icon">🔐</div>
            <h2 class="modal-title">دسترسی ویژه</h2>
            <p class="modal-text">برای مشاهده بیوگرافی {{ $profile->title }} رمز عبور را وارد کنید</p>
            <form id="passwordForm">
                @csrf
                <input type="password"
                       name="password"
                       id="passwordInput"
                       placeholder="رمز عبور"
                       required
                       autofocus
                       class="modal-input">
                <button type="submit"
                        class="modal-button"
                        onclick="createRippleEffect(event)">
                    تأیید و ورود
                </button>
                <div id="errorMessage" class="error-message"></div>
            </form>
        </div>
    </div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', async () => {
        // ایجاد افکت ریپل مدرن
        window.createRippleEffect = function(event) {
            const element = event.currentTarget;

            // ایجاد دایره ریپل
            const ripple = document.createElement('div');
            const rect = element.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);

            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = event.clientX - rect.left - size / 2 + 'px';
            ripple.style.top = event.clientY - rect.top - size / 2 + 'px';
            ripple.style.position = 'absolute';
            ripple.style.borderRadius = '50%';
            ripple.style.background = 'radial-gradient(circle, rgba(255,255,255,0.3) 0%, transparent 70%)';
            ripple.style.pointerEvents = 'none';
            ripple.style.zIndex = '1';
            ripple.style.transform = 'scale(0)';
            ripple.style.transition = 'transform 0.6s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.6s ease';

            element.style.position = 'relative';
            element.style.overflow = 'hidden';
            element.appendChild(ripple);

            // انیمیشن ریپل
            requestAnimationFrame(() => {
                ripple.style.transform = 'scale(2)';
                ripple.style.opacity = '0';
            });

            // حذف المان بعد از انیمیشن
            setTimeout(() => {
                ripple.remove();
            }, 600);
        };

        // انیمیشن اسکرول
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        // اعمال انیمیشن به المان‌ها
        document.querySelectorAll('.social-node, .description-box').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px) scale(0.95)';
            el.style.transition = 'opacity 0.8s ease, transform 0.8s ease';

            observer.observe(el);

            // انیمیشن ورود
            setTimeout(() => {
                if (el.getBoundingClientRect().top < window.innerHeight * 0.9) {
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0) scale(1)';
                }
            }, 100);
        });

        // مدیریت لاگین رمز
        const hasPassword = {{ $hasPassword ? 'true' : 'false' }};
        const hasAccess = {{ $hasAccess ? 'true' : 'false' }};

        if (!hasPassword || hasAccess) {
            await loadMainContent();
        }

        const passwordForm = document.getElementById('passwordForm');
        passwordForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            createRippleEffect(e);

            const password = document.getElementById('passwordInput').value;
            const errorDiv = document.getElementById('errorMessage');
            errorDiv.textContent = '';

            // افکت زیبای input
            const input = document.getElementById('passwordInput');
            input.style.borderColor = 'var(--button-bg)';
            input.style.boxShadow = '0 0 0 4px rgba(99, 102, 241, 0.15)';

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
                    // انیمیشن موفقیت
                    const modal = document.getElementById('passwordModal');
                    modal.style.opacity = '0';
                    modal.style.transform = 'scale(0.9)';

                    setTimeout(() => {
                        modal.style.display = 'none';

                        // حذف بلور با انیمیشن
                        const bioContent = document.getElementById('bio-content');
                        bioContent.classList.remove('blur-content');
                        bioContent.style.filter = 'blur(0) brightness(1)';
                        bioContent.style.transition = 'filter 0.8s cubic-bezier(0.4, 0, 0.2, 1)';

                        // رفرش صفحه
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    }, 300);
                } else {
                    errorDiv.textContent = data.message || 'رمز عبور صحیح نیست';

                    // انیمیشن لرزش
                    input.style.animation = 'shake 0.5s';
                    setTimeout(() => {
                        input.style.animation = '';
                        input.style.borderColor = '#ff4757';
                        input.style.boxShadow = '0 0 0 4px rgba(255, 71, 87, 0.15)';
                    }, 500);
                }
            } catch (err) {
                errorDiv.textContent = 'خطای شبکه: ' + err.message;
                input.style.borderColor = '#ff4757';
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
                    placeholder.style.transform = 'scale(0.9)';

                    setTimeout(() => {
                        placeholder.innerHTML = data.html;

                        // اعمال انیمیشن به محتوای جدید
                        setTimeout(() => {
                            document.querySelectorAll('.social-node, .description-box').forEach(el => {
                                observer.observe(el);
                            });
                        }, 100);
                    }, 300);
                } else {
                    placeholder.innerHTML = `
                            <div class="error-state">
                                <div style="font-size: 4rem; margin-bottom: 1rem; color: #ff4757;">⚠️</div>
                                <h3 style="color: var(--text-color); margin-bottom: 0.5rem;">خطا در بارگذاری</h3>
                                <p style="color: var(--text-color); opacity: 0.7;">${data.message || 'لطفاً دوباره تلاش کنید'}</p>
                            </div>
                        `;
                }
            } catch (err) {
                placeholder.innerHTML = `
                        <div class="error-state">
                            <div style="font-size: 4rem; margin-bottom: 1rem; color: #ff4757;">❌</div>
                            <h3 style="color: var(--text-color); margin-bottom: 0.5rem;">خطای اتصال</h3>
                            <p style="color: var(--text-color); opacity: 0.7;">${err.message}</p>
                        </div>
                    `;
            }
        }

        // اضافه کردن استایل‌های انیمیشن
        const style = document.createElement('style');
        style.textContent = `
                @keyframes shake {
                    0%, 100% { transform: translateX(0); }
                    10%, 30%, 50%, 70%, 90% { transform: translateX(-10px); }
                    20%, 40%, 60%, 80% { transform: translateX(10px); }
                }

                .loading-spinner {
                    width: 70px;
                    height: 70px;
                    margin: 0 auto;
                    border: 4px solid rgba(99, 102, 241, 0.1);
                    border-top: 4px solid var(--button-bg);
                    border-radius: 50%;
                    animation: rotateSlow 1.5s linear infinite;
                }

                .visible {
                    opacity: 1 !important;
                    transform: translateY(0) scale(1) !important;
                }
            `;
        document.head.appendChild(style);
    });
</script>
</body>
</html>
