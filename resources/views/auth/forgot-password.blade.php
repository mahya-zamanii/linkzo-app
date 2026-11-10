@extends('auth.guest')

@section('title', 'Linkzo فراموشی رمز عبور')

@section('content')
    <section>
        <div class="container-fluid p-0">
            <div class="row m-0">
                <div class="col-12 p-0">
                    <div class="login-card">
                        <!-- Session Status -->
                        <x-auth-session-status class="mb-4 text-muted" :status="session('status')" />

                        <form class="theme-form login-form" method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <h4 class="mb-3">فراموشی رمز عبور</h4>
                            <div class="mb-4 text-sm text-muted">
                                {{ __('رمز عبور خود را فراموش کرده‌اید؟ مشکلی نیست. آدرس ایمیل خود را وارد کنید تا لینک بازنشانی رمز عبور برای شما ارسال شود.') }}
                            </div>

                            <!-- Email Address -->
                            <div class="form-group">
                                <label>آدرس ایمیل</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i data-feather="mail"></i></span>
                                    <x-text-input id="email" class="form-control" type="email" name="email" :value="old('email')" required autofocus placeholder="Test@gmail.com" />
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group">
                                <x-primary-button class="btn btn-primary btn-block">
                                    {{ __('ارسال لینک بازنشانی') }}
                                </x-primary-button>
                            </div>

                            <!-- Register Link -->
                            @if (Route::has('register'))
                                <p>حساب کاربری ندارید؟ <a class="ps-2" href="{{ route('register') }}">ایجاد حساب کاربری</a></p>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
