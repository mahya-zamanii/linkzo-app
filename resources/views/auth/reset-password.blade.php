@extends('auth.guest')

@section('title', 'بازنشانی رمز عبور Linkzo')

@section('content')
    <section>
        <div class="container-fluid p-0">
            <div class="row m-0">
                <div class="col-12 p-0">
                    <div class="login-card">
                        <form class="theme-form login-form" method="POST" action="{{ route('password.store') }}">
                            @csrf
                            <input type="hidden" name="token" value="{{ $request->route('token') }}">
                            <h4 class="mb-3">بازنشانی رمز عبور</h4>

                            <!-- Email Address -->
                            <div class="form-group">
                                <label>آدرس ایمیل</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i data-feather="mail"></i></span>
                                    <x-text-input id="email" class="form-control" type="email" name="email" :value="old('email', $request->email)" required autofocus placeholder="Test@gmail.com" />
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
                            </div>

                            <!-- Password -->
                            <div class="form-group">
                                <label>رمز عبور جدید</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i data-feather="lock"></i></span>
                                    <x-text-input id="password" class="form-control" type="password" name="password" required autocomplete="new-password" placeholder="*********" />
                                    <div class="show-hide"><span class="show">نمایش</span></div>
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />
                            </div>

                            <!-- Password Confirmation -->
                            <div class="form-group">
                                <label>تکرار رمز عبور جدید</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i data-feather="lock"></i></span>
                                    <x-text-input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="*********" />
                                </div>
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-danger" />
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group">
                                <x-primary-button class="btn btn-primary btn-block">
                                    {{ __('بازنشانی رمز عبور') }}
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
