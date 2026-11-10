@extends('auth.guest')

@section('title', 'ثبت‌نام Linkzo')

@section('content')
    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-7">
                    <img class="bg-img-cover bg-center" src="{{ asset('assets/images/login.jpg') }}" alt="registerpage">
                </div>
                <div class="col-xl-5 p-0">
                    <div class="login-card">
                        <!-- Session Status -->
                        <x-auth-session-status class="mb-4" :status="session('status')" />

                        <form class="theme-form login-form" method="POST" action="{{ route('register') }}">
                            @csrf
                            <h4>ثبت‌نام</h4>
                            <h6>حساب کاربری جدید ایجاد کنید.</h6>

                            <!-- Name -->
                            <div class="form-group">
                                <label>نام</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i data-feather="user"></i></span>
                                    <x-text-input id="name" class="form-control" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="نام شما" />
                                </div>
                                <x-input-error :messages="$errors->get('name')" class="mt-2 text-danger" />
                            </div>

                            <!-- Email Address -->
                            <div class="form-group">
                                <label>آدرس ایمیل</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i data-feather="mail"></i></span>
                                    <x-text-input id="email" class="form-control" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="Test@gmail.com" />
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
                            </div>

                            <!-- Password -->
                            <div class="form-group">
                                <label>رمز عبور</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i data-feather="lock"></i></span>
                                    <x-text-input id="password" class="form-control" type="password" name="password" required autocomplete="new-password" placeholder="*********" />
                                    <div class="show-hide"><span class="show">نمایش</span></div>
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />
                            </div>

                            <!-- Password Confirmation -->
                            <div class="form-group">
                                <label>تکرار رمز عبور</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i data-feather="lock"></i></span>
                                    <x-text-input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="*********" />
                                </div>
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-danger" />
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group">
                                <x-primary-button class="btn btn-primary btn-block">
                                    {{ __('ثبت‌نام') }}
                                </x-primary-button>
                            </div>

                            <!-- Login Link -->
                            @if (Route::has('login'))
                                <p>قبلاً حساب کاربری دارید؟ <a class="ms-2" href="{{ route('login') }}">وارد شوید</a></p>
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
