<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Linkzo - مدیریت لینک، بیو و QR کد</title>

    <!-- فونت -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!--<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;600;800&display=swap" rel="stylesheet">-->

    <link rel="icon" type="image/png" href="{{ asset('assets/images/Link.png') }}"/>

    <style>
        :root{
            --bg:#0f172a;
            --card:#111827;
            --muted:#94a3b8;
            --text:#e5e7eb;
            --primary:#22c55e;
            --primary-2:#10b981;
            --grad-1:#0ea5e9;
            --grad-2:#14b8a6;
            --ring:rgba(34,197,94,.4);
            --radius:18px;
            --shadow:0 20px 60px rgba(0,0,0,.35);
        }

        *{box-sizing:border-box}
        html,body{height:100%}
        body{
            margin:0;
            background: radial-gradient(1200px 599px at 80% 50%, rgba(20,184,166,.15), transparent 60%),
            radial-gradient(1000px 600px at -10% 50%, rgba(14,165,233,.15), transparent 60%),
            var(--bg);
            color:var(--text);
            font-family:'Vazirmatn', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            line-height:1.9;
            overflow-x:hidden;
        }

        a{color:inherit;text-decoration:none}
        .container{width:min(1200px, 92%); margin-inline:auto}

        /* Nav */
        .nav{
            position:sticky; top:0; z-index:50;
            backdrop-filter:saturate(180%) blur(10px);
            background:linear-gradient(to right, rgba(15,23,42,.85), rgba(17,24,39,.75));
            border-bottom:1px solid rgba(255,255,255,.06);
        }
        .nav-inner{display:flex; align-items:center; justify-content:space-between; height:68px;}
        .brand{display:flex; align-items:center; gap:.6rem; font-weight:800; letter-spacing:.3px}
        .dot{width:10px;height:10px;border-radius:999px;background:linear-gradient(135deg,var(--grad-1),var(--grad-2));box-shadow:0 0 20px rgba(20,184,166,.6)}
        .menu{display:flex; gap:1.2rem; align-items:center}
        .menu a{color:#cbd5e1; font-weight:600}
        .cta{padding:.75rem 1.1rem; background:linear-gradient(135deg,var(--primary),var(--primary-2));
            border:none; color:#08131a; font-weight:800; border-radius:12px; box-shadow:0 10px 30px rgba(16,185,129,.25);
            transition:.25s transform, .25s box-shadow}
        .cta:hover{transform:translateY(-2px); box-shadow:0 16px 40px rgba(16,185,129,.35)}

        /* Hero */
        .hero{
            position:relative; overflow:hidden;
            padding:clamp(64px, 10vw, 120px) 0 64px;
            background:
                radial-gradient(900px 600px at 30% -10%, rgba(34,197,94,.12), transparent 60%),
                radial-gradient(700px 500px at 100% 0%, rgba(14,165,233,.12), transparent 60%);
        }
        .hero-grid{display:grid; grid-template-columns: 1.2fr 1fr; gap:40px; align-items:center}
        .kicker{display:inline-flex; align-items:center; gap:.5rem; color:#a7f3d0;
            font-weight:800; background:rgba(16,185,129,.12); border:1px solid rgba(16,185,129,.25);
            padding:.35rem .7rem; border-radius:999px}
        .hero h1{font-size:clamp(28px, 4.8vw, 54px); margin:.6rem 0 .5rem; line-height:1.25; font-weight:900}
        .hero p{color:var(--muted); font-size:clamp(14px, 2.2vw, 18px)}
        .hero-actions{display:flex; gap:.8rem; margin-top:1.2rem; flex-wrap:wrap}
        .ghost{padding:.7rem 1rem; border-radius:12px; border:1px solid rgba(148,163,184,.25); color:#cbd5e1; font-weight:700}
        .stats{display:grid; grid-template-columns:repeat(3,1fr); gap:14px; margin-top:22px}
        .stat{background:rgba(255,255,255,.03); border:1px solid rgba(255,255,255,.06); border-radius:14px; padding:14px 16px}
        .stat b{display:block; font-size:20px}
        .stat span{color:var(--muted); font-size:13px}

        /* URL mock */
        .mock{
            background:linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.02));
            border:1px solid rgba(255,255,255,.08);
            border-radius:var(--radius);
            box-shadow:var(--shadow);
            padding:18px;
            position:relative;
        }
        .mock .row{display:grid; grid-template-columns: 120px 1fr; gap:12px; align-items:center; margin-bottom:10px}
        .badge{display:inline-flex; align-items:center; gap:.45rem; padding:.35rem .6rem; border-radius:999px;
            background:rgba(255,255,255,.06); color:#cbd5e1; font-weight:700; font-size:13px}
        .url{background:#0b1220; border:1px dashed rgba(148,163,184,.25); color:#93c5fd; padding:.6rem .8rem; border-radius:10px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap}
        .arrow{font-weight:900; text-align:center; color:#86efac}

        /* Section */
        section{padding:59px 0}
        .section-title{font-size:32px; margin-bottom:12px; font-weight:900}
        .section-sub{color:var(--muted); margin-bottom:28px}

        /* Features */
        .features-grid{display:grid; grid-template-columns:repeat(12,1fr); gap:18px}
        .card{
            grid-column:span 6;
            background:linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.02));
            border:1px solid rgba(255,255,255,.06);
            border-radius:var(--radius);
            padding:22px;
            box-shadow:var(--shadow);
            transition:transform .25s ease, box-shadow .25s ease;
        }
        .card:hover{transform:translateY(-4px); box-shadow:0 28px 70px rgba(0,0,0,.45)}
        .card h3{margin:6px 0 8px; font-size:20px}
        .card p{color:var(--muted)}
        .icon{
            width:42px;height:42px; display:grid; place-items:center; border-radius:12px;
            background:linear-gradient(135deg, rgba(14,165,233,.15), rgba(34,197,94,.15));
            border:1px solid rgba(255,255,255,.08);
            font-size:24px;
        }

        /* Benefits */
        .benefits{background:
            radial-gradient(800px 500px at 10% 0%, rgba(14,165,233,.14), transparent 60%),
            radial-gradient(900px 600px at 100% 40%, rgba(34,197,94,.12), transparent 60%)}
        .benefit-list{display:grid; grid-template-columns:repeat(12,1fr); gap:18px}
        .benefit{grid-column:span 3; background:rgba(255,255,255,.03); border:1px solid rgba(255,255,255,.06); border-radius:16px; padding:18px}
        .benefit h4{margin:.3rem 0 .4rem}
        .benefit p{color:var(--muted); font-size:14px}

        /* CTA block */
        .cta-block{
            margin-top:26px;
            display:flex; align-items:center; justify-content:space-between; gap:18px; flex-wrap:wrap;
            background:linear-gradient(135deg, rgba(34,197,94,.12), rgba(14,165,233,.12));
            border:1px solid rgba(255,255,255,.08);
            border-radius:20px; padding:22px;
        }

        /* Footer */
        footer{
            border-top:1px solid rgba(255,255,255,.08);
            padding:32px 0 44px;
            color:#cbd5e1;
            background:linear-gradient(180deg, transparent, rgba(255,255,255,.02));
        }
        .foot-grid{display:grid; grid-template-columns:2fr 1fr 1fr; gap:24px}
        .foot h5{margin:0 0 10px; font-size:16px}
        .foot a{display:inline-block; color:#cbd5e1; opacity:.85; margin:.2rem 0}
        .copyright{margin-top:18px; color:#9aa9bd; font-size:14px}

        /* Responsive */
        @media (max-width: 960px){
            .hero-grid{grid-template-columns:1fr; gap:28px}
            .stats{grid-template-columns:repeat(3, minmax(0,1fr))}
            .mock .row{grid-template-columns:1fr}
            .benefit{grid-column:span 6}
            .card{grid-column:span 12}
            .foot-grid{grid-template-columns:1fr 1fr}
        }
        @media (max-width: 640px){
            .menu a.hide-sm{display:none}
            .benefit{grid-column:span 12}
            .stats{grid-template-columns:1fr}
            .section-title{font-size:26px}
        }

        /* Scroll reveal */
        .reveal{opacity:0; transform:translateY(16px); transition:opacity .6s ease, transform .6s ease}
        .reveal.show{opacity:1; transform:none}
    </style>
</head>
<body>

<!-- ناوبری -->
<nav class="nav">
    <div class="container nav-inner">
        <div class="brand">
            <span class="dot"></span>
            <span>Linkzo</span>
        </div>
        <div class="menu">
            <a href="#features">ویژگی‌ها</a>
            <a href="#benefits">مزایا</a>
            <a href="{{route('links.index')}}" target="_blank" class="cta">شروع رایگان</a>
        </div>
    </div>
</nav>

<!-- هیرو -->
<header class="hero">
    <div class="container hero-grid">
        <div>
            <span class="kicker">جدیدترین نسخه - ۱۴۰۵</span>
            <h1>لینک‌ها، بیوگرافی و QRهایتان را هوشمند کنید</h1>
            <p>کوتاه‌کننده لینک، سازنده صفحه بیوگرافی شخصی، کارت ویزیت دیجیتال و تولید انبوه QR<br/>با آمار پیشرفته، امنیت بالا و قابلیت‌های سفارشی‌سازی حرفه‌ای</p>

            <div class="hero-actions">
                <a href="{{route('links.index')}}" target="_blank" class="cta">شروع رایگان</a>
                <a href="{{route('links.index')}}" target="_blank" class="ghost">مشاهده دمو</a>
            </div>

            <div class="stats">
                <div class="stat"><b>1M+</b><span>لینک کوتاه شده</span></div>
                <div class="stat"><b>50K+</b><span>کاربر فعال</span></div>
                <div class="stat"><b>99.9%</b><span>آپتایم</span></div>
            </div>
        </div>

        <div class="mock reveal">
            <div class="row">
                <span class="badge">لینک اصلی</span>
                <div class="url">https://example.com/very-long-url...</div>
            </div>
            <div class="row">
                <span class="badge">⚡ لینک کوتاه</span>
                <div class="url" style="color:#86efac">linkzo.ir/abc123</div>
            </div>
            <div class="row">
                <span class="badge">صفحه بیو</span>
                <div class="url" style="color:#a7f3d0">linkzo.ir/username</div>
            </div>
            <div class="row">
                <span class="badge">آمار</span>
                <div class="url">1,234 کلیک + بازدید</div>
            </div>
        </div>
    </div>
</header>

<!-- ویژگی‌ها -->
<section id="features">
    <div class="container">
        <h2 class="section-title">همه چیز که نیاز دارید</h2>
        <p class="section-sub">ابزارهای قدرتمند برای مدیریت لینک، بیو، کارت ویزیت و QRهای حرفه‌ای</p>

        <div class="features-grid">
            <!-- کارت‌های قبلی -->
            <article class="card reveal">
                <div class="icon"><img class="img-fluid for-light me-2" src="{{ asset('assets/images/Link.png') }}" alt="لینک" width="32" height="29"></div>
                <h3>کوتاه‌سازی پیشرفته</h3>
                <p>لینک‌های طولانی را در کمتر از یک ثانیه به لینک‌های کوتاه و حرفه‌ای تبدیل کنید</p>
                <div class="url" style="margin-top:12px">example.com/very-long-url <span class="arrow">→</span> linkzo.ir/abc</div>
            </article>

            <article class="card reveal">
                <div class="icon"><img class="img-fluid for-light me-2" src="{{ asset('assets/images/QRcode.png') }}" alt="QRCode" width="37" height="30"></div>
                <h3>ساخت QRcode</h3>
                <p>تولید کدهای QRcode زیبا و قابل تنظیم برای استفاده در مارکتینگ و چاپ</p>
            </article>

            <!-- کارت‌های جدید اضافه‌شده -->
            <article class="card reveal">
                <div class="icon"><img class="img-fluid for-light me-2" src="{{ asset('assets/images/bio.png') }}" alt="Bulk QR" width="37" height="30"></div>
                <h3>بیوگرافی ساز پیشرفته</h3>
                <p>صفحه بیوگرافی شخصی با قالب‌های اختصاصی، رمز عبور، لینک منحصربه‌فرد، تغییر رنگ، فونت، آمار بازدید، سایز و قابلیت‌های سفارشی‌سازی کامل</p>
                <div class="url" style="margin-top:12px">linkzo.ir/yourname <span class="arrow">→</span> کاملاً شخصی‌سازی‌شده</div>
            </article>

            <article class="card reveal">
                <div class="icon">🔐</div>
                <h3>لینک‌های رمزدار و زمان‌دار</h3>
                <p>کوتاه‌سازی پیشرفته با افزودن رمز عبور و تاریخ انقضا برای کنترل کامل دسترسی به لینک‌ها</p>
                <div class="url" style="margin-top:12px">linkzo.ir/secret123 <span class="arrow">→</span> منقضی پس از ۷ روز</div>
            </article>

            <article class="card reveal">
                <div class="icon">🪪</div>
                <h3>کارت ویزیت دیجیتال با QR</h3>
                <p>ساخت کارت ویزیت آنلاین زیبا همراه با QR کد برای شبکه‌سازی، معرفی و اشتراک‌گذاری آسان اطلاعات تماس</p>
            </article>

            <article class="card reveal">
                <div class="icon"><img class="img-fluid for-light me-2" src="{{ asset('assets/images/Bulk_QR.png') }}" alt="Bulk QR" width="35" height="25"></div>
                <h3>تولید QR انبوه</h3>
                <p>بارگذاری فایل CSV و تولید همزمان صدها QR کد سفارشی برای کمپین‌ها، محصولات یا لیست‌های بزرگ</p>
            </article>

            <article class="card reveal">
                <div class="icon">📊</div>
                <h3>آمار جامع</h3>
                <p>مشاهده آمار دقیق کلیک‌ها، مکان جغرافیایی، دستگاه و زمان بازدید</p>
            </article>

            <article class="card reveal">
                <div class="icon">🔒</div>
                <h3>امنیت بالا</h3>
                <p>حفاظت کامل از لینک‌ها و صفحات با رمزگذاری و سیستم‌های امنیتی پیشرفته </p>
            </article>
        </div>
    </div>
</section>

<!-- مزایا -->
<section id="benefits" class="benefits">
    <div class="container">
        <h2 class="section-title">چرا Linkzo؟</h2>

        <div class="benefit-list">
            <div class="benefit reveal">
                <h4>⚡ سرعت بالا</h4>
                <p>کوتاه‌سازی فوری لینک‌ها و QR با کمترین زمان پاسخ‌دهی</p>
            </div>
            <div class="benefit reveal">
                <h4>🎨 طراحی زیبا</h4>
                <p>رابط کاربری مدرن و جذاب برای تجربه‌ای لذت‌بخش</p>
            </div>
            <div class="benefit reveal">
                <h4>📈 آمار دقیق</h4>
                <p>گزارش‌های تفصیلی از عملکرد لینک‌ها، بیو و QRهایتان</p>
            </div>
            <div class="benefit reveal">
                <h4>🛡️ حریم خصوصی</h4>
                <p>حفظ کامل اطلاعات و حریم خصوصی کاربران</p>
            </div>
        </div>

        <div class="cta-block reveal" id="start">
            <div>
                <h3 class="section-title" style="margin:0;font-size:22px">آماده شروع هستید؟</h3>
                <p class="section-sub" style="margin:6px 0 0">همین حالا شروع کنید و تفاوت را تجربه کنید</p>
            </div>
            <a href="{{route('links.index')}}" class="cta">شروع رایگان</a>
        </div>
    </div>
</section>

<!-- فوتر -->
<footer>
    <div class="container foot-grid">
        <div class="foot">
            <div class="brand" style="margin-bottom:10px"><span class="dot"></span><span>Linkzo</span></div>
            <div style="opacity:.85">کوتاه‌کننده لینک نسل جدید</div>
        </div>
        <div class="foot">
            <h5>پشتیبانی</h5>
            <a href="#docs">راهنما</a><br/>
            <a href="tel:+989120789932">تماس</a><br/>
            <a href="#faq">FAQ</a>
        </div>
    </div>
</footer>

<script>
    // اسکرول نرم به انکرها
    document.querySelectorAll('a[href^="#"]').forEach(a=>{
        a.addEventListener('click', e=>{
            const id = a.getAttribute('href');
            if(id.length>1){
                e.preventDefault();
                document.querySelector(id)?.scrollIntoView({behavior:'smooth', block:'start'});
            }
        });
    });

    // نمایش تدریجی کارت‌ها هنگام اسکرول
    const io = new IntersectionObserver((entries)=>{
        entries.forEach(en=>{
            if(en.isIntersecting){
                en.target.classList.add('show');
                io.unobserve(en.target);
            }
        });
    }, {threshold:.12});
    document.querySelectorAll('.reveal').forEach(el=>io.observe(el));
</script>
</body>
</html>
