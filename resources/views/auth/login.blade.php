@extends('auth.guest')

@section('title', 'ورود')

@section('content')
    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-7">
                    <img class="bg-img-cover bg-center" src="{{ asset('assets/images/login.jpg') }}" alt="login page">
                </div>
                <div class="col-xl-5 p-0">
                    <div class="login-card">
                        <!-- Session Status -->
                        <x-auth-session-status class="mb-4" :status="session('status')" />

                        <form class="theme-form login-form" method="POST" action="{{ route('login') }}">
                            @csrf
                            <h4>ورود</h4>
                            <h6>خوش آمدید! به حساب کاربری خود وارد شوید.</h6>

                            @if($errors->has('account') || $errors->has('email'))
                                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                    <i class="bx bx-error-circle me-2"></i>
                                    {{ $errors->first('account') ?? $errors->first('email') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="بستن"></button>
                                </div>
                            @endif

                            <!-- Email Address -->
                            <div class="form-group">
                                <label>آدرس ایمیل</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i data-feather="mail"></i></span>
                                    <x-text-input id="email" class="form-control" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" value="test@gmail.com" />
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
                            </div>

                            <!-- Password -->
                            <div class="form-group">
                                <label>رمز عبور</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i data-feather="lock"></i></span>
                                    <x-text-input id="password" class="form-control" type="password" name="password"  required autocomplete="current-password" value="12345678" />
                                    <div class="show-hide"><span class="show">نمایش</span></div>
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />
                            </div>

                            <!-- Remember Me -->
                            <div class="form-group">
                                <div class="checkbox">
                                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                                    <label class="text-muted" for="remember_me">مرا به خاطر بسپار</label>
                                </div>
                                @if (Route::has('password.request'))
                                    <a class="link" href="{{ route('password.request') }}">فراموشی رمز عبور؟</a>
                                @endif
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group">
                                <x-primary-button class="btn btn-primary btn-block">
                                    {{ __('وارد شوید') }}
                                </x-primary-button>
                            </div>

                            <!-- Social Login -->
                            <div class="login-social-title">
                                <h5>شبکه‌های اجتماعی</h5>
                            </div>
                            <div class="form-group">
                                <ul class="login-social">
                                    <li><a href="https://www.linkedin.com/" target="_blank"><i data-feather="linkedin"></i></a></li>
                                    <li><a href="https://twitter.com/" target="_blank"><i data-feather="twitter"></i></a></li>
                                    <li><a href="https://www.facebook.com/" target="_blank"><i data-feather="facebook"></i></a></li>
                                    <li><a href="https://www.instagram.com/" target="_blank"><i data-feather="instagram"></i></a></li>
                                </ul>
                            </div>

                            <!-- Register Link -->
                            @if (Route::has('register'))
                                <p>حساب کاربری ندارید؟ <a class="ms-2" href="{{ route('register') }}">ایجاد حساب کاربری</a></p>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('.show-hide').click(function () {
                var input = $(this).closest('.input-group').find('input');
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    $(this).find('span').text('مخفی');
                } else {
                    input.attr('type', 'password');
                    $(this).find('span').text('نمایش');
                }
            });
        });
    </script>
@endpush
