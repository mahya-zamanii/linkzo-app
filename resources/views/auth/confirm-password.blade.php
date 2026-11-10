@extends('auth.guest')

@section('title', 'Linkzo تأیید رمز عبور')

@section('content')
    <section>
        <div class="container-fluid p-0">
            <div class="row m-0">
                <div class="col-12 p-0">
                    <div class="login-card">
                        <form class="theme-form login-form" method="POST" action="{{ route('password.confirm') }}">
                            @csrf
                            <h4 class="mb-3">تأیید رمز عبور</h4>
                            <div class="mb-4 text-sm text-muted">
                                {{ __('این بخش امن است. لطفاً رمز عبور خود را برای ادامه وارد کنید.') }}
                            </div>

                            <!-- Password -->
                            <div class="form-group">
                                <label>رمز عبور</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i data-feather="lock"></i></span>
                                    <x-text-input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" placeholder="*********" />
                                    <div class="show-hide"><span class="show">نمایش</span></div>
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group">
                                <x-primary-button class="btn btn-primary btn-block">
                                    {{ __('تأیید') }}
                                </x-primary-button>
                            </div>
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
