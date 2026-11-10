<!-- Page Sidebar Start -->
<div class="sidebar-wrapper">
    <div>
        <style>
            .logo-wrapper {
                min-height: 80px;
                max-height: 80px;
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                position: relative;
            }

            .logo-wrapper a {
                display: flex;
                align-items: center;
                justify-content: center;
                max-height: 70px;
                max-width: 100%;
            }

            .logo-wrapper img {
                max-height: 75px !important;
                width: auto !important;
                max-width: 200px !important;
                object-fit: contain !important;
            }

            /* برای موبایل */
            @media (max-width: 768px) {
                .logo-wrapper {
                    min-height: 60px;
                    max-height: 60px;
                }
                .logo-wrapper img {
                    max-height: 50px !important;
                }
            }
        </style>

        <div class="logo-wrapper">
            <a href="{{ route('links.index') }}">
                @if($settings && $settings->logo_path)
                    <img src="{{ asset($settings->logo_path) }}"
                         alt="Logo"
                         onerror="this.onerror=null; this.src='{{ asset('assets/images/logo/small-logo.png') }}'">
                @else
                    <img class="img-fluid for-light" src="{{ asset('assets/images/logo/small-logo.png') }}" alt="">
                    <img style="filter: brightness(0) saturate(100%) invert(30%) sepia(80%) saturate(500%) hue-rotate(180deg);" class="img-fluid for-dark" src="{{ asset('assets/images/logo/small-logo.png') }}" alt="">
                @endif
            </a>
            <div class="back-btn"><i class="fa fa-angle-right"></i></div>
        </div>

        <div class="logo-icon-wrapper">
            <a href="{{ route('links.index') }}">
                <img class="img-fluid" src="{{ asset('assets/images/logo/small-logo.png') }}" alt="">
            </a>
        </div>

        <nav class="sidebar-main">
            <div class="left-arrow" id="left-arrow">
                <i data-feather="arrow-left"></i>
            </div>

            <div id="sidebar-menu">
                <ul class="sidebar-links" id="simple-bar">

                    <li class="back-btn">
                        <a href="{{ route('links.index') }}">
                            <img class="img-fluid" src="{{ asset('assets/images/logo/small-logo.png') }}" alt="">
                        </a>
                        <div class="mobile-back text-end">
                            <span>بازگشت</span>
                            <i class="fa fa-angle-left ps-2" aria-hidden="true"></i>
                        </div>
                    </li>

                    <!-- داشبورد -->
                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i data-feather="home" class="me-2"></i>
                            <span>داشبورد</span>
                        </a>
                    </li>

                    <!-- Bio Profile -->
                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->routeIs('bio.*') ? 'active' : '' }}" href="{{ route('bio.index') }}">
                            <img class="img-fluid for-light me-2" src="{{ asset('assets/images/bio.png') }}" alt="Bulk QR" width="28" height="28">
                            <img class="img-fluid for-dark me-2" src="{{ asset('assets/images/bio.png') }}" alt="Bulk QR" width="28" height="28">
                            <span>بیوگرافی ساز Bio</span>
                        </a>
                    </li>

                    <hr class="hr-sidebar">

                    <!-- کوتاه‌کننده لینک ساده -->
                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->routeIs('links.*') ? 'active' : '' }}" href="{{ route('links.index') }}">
                            <img class="img-fluid for-light me-2" src="{{ asset('assets/images/Link.png') }}" alt="لینک" width="26" height="26">
                            <img class="img-fluid for-dark me-2" src="{{ asset('assets/images/Link.png') }}" alt="لینک" width="26" height="26">
                            <span>کوتاه‌کننده لینک ساده</span>
                        </a>
                    </li>

                    <!-- 🔥 لینک کوتاه پیشرفته -->
                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->routeIs('advanced-links.*') ? 'active' : '' }}" href="{{ route('advanced-links.index') }}">
                            <img class="img-fluid for-light me-2" src="{{ asset('assets/images/qradvanced.png') }}" alt="Advanced Link" width="26" height="26">
                            <img class="img-fluid for-dark me-2" src="{{ asset('assets/images/qradvanced.png') }}" alt="Advanced Link" width="26" height="26">
                            <span>کوتاه‌کننده پیشرفته</span>
                        </a>
                    </li>

                    <hr class="hr-sidebar">

                    <!-- QRCode Generator -->
                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->routeIs('qrcode.*') ? 'active' : '' }}" href="{{ route('qrcode.index') }}">
                            <img class="img-fluid for-light me-2" src="{{ asset('assets/images/QRcode.png') }}" alt="QRCode" width="32" height="32">
                            <img class="img-fluid for-dark me-2" src="{{ asset('assets/images/QRcode.png') }}" alt="QRCode" width="32" height="32">
                            <span>ساخت QrCode</span>
                        </a>
                    </li>

                    <!-- vCard QR -->
                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->routeIs('contact-qrs.*') ? 'active' : '' }}" href="{{ route('contact-qrs.index') }}">
                            <img class="img-fluid for-light me-2" src="{{ asset('assets/images/vcard.png') }}" alt="مخاطب" width="28" height="28">
                            <img class="img-fluid for-dark me-2" src="{{ asset('assets/images/vcard.png') }}" alt="مخاطب" width="28" height="28">
                            <span>کارت ویزیت QR</span>
                        </a>
                    </li>

                    <!-- Bulk QR -->
                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->routeIs('bulk-qrs.*') ? 'active' : '' }}" href="{{ route('bulk-qrs.index') }}">
                            <img class="img-fluid for-light me-2" src="{{ asset('assets/images/Bulk_QR.png') }}" alt="Bulk QR" width="28" height="28">
                            <img class="img-fluid for-dark me-2" src="{{ asset('assets/images/Bulk_QR.png') }}" alt="Bulk QR" width="28" height="28">
                            <span>QR انبوه</span>
                        </a>
                    </li>

                    <!-- پروفایل و خروج -->
                    <li style="position: absolute; bottom: 20px;" class="sidebar-list">
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <a class="sidebar-link sidebar-title link-nav {{ request()->routeIs('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                                <i data-feather="user" class="me-2"></i>
                                @if(auth()->check() && auth()->user()->isSuperAdmin())
                                    <span>پروفایل/تنظیمات</span>
                                @else
                                    <span>پروفایل</span>
                                @endif
                            </a>
                            <span class="text-muted" style="font-size: 1.2rem;">|</span>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <a href="#" class="sidebar-link sidebar-title link-nav" onclick="this.closest('form').submit(); return false;">
                                    <i data-feather="log-out" class="me-2"></i>
                                    <span>خروج</span>
                                </a>
                            </form>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="right-arrow" id="right-arrow">
                <i data-feather="arrow-right"></i>
            </div>
        </nav>
    </div>
</div>
<!-- Page Sidebar Ends -->
