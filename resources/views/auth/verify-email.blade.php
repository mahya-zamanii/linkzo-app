<x-guest-layout>
    {{-- اضافه کردن فونت فقط برای همین صفحه --}}
    <style>
        @import url('https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font/dist/font-face.css');
        .persian-text {
            font-family: Vazir, Tahoma, sans-serif !important;
            direction: rtl;
            text-align: right;
        }
    </style>

    <div class="mb-4 text-sm text-gray-600 persian-text leading-relaxed">
        {{ __('با تشکر از ثبت‌نام شما! قبل از شروع، لطفاً آدرس ایمیل خود را با کلیک روی لینکی که برایتان ارسال کردیم تأیید کنید. اگر ایمیل را دریافت نکردید، می‌توانیم دوباره آن را برایتان ارسال کنیم.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600 persian-text">
            {{ __('یک لینک تأیید جدید به آدرس ایمیلی که هنگام ثبت‌نام وارد کرده‌اید ارسال شد.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between persian-text">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button class="persian-text">
                    {{ __('ارسال مجدد ایمیل تأیید') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                    class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 persian-text">
                {{ __('خروج') }}
            </button>
        </form>
    </div>
</x-guest-layout>
