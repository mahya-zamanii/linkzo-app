<p class="mb-3 text-muted ">
    برای امنیت بیشتر، از رمز عبور طولانی و تصادفی استفاده کنید.
</p>

<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <div class="mb-3">
        <label for="update_password_current_password" class="form-label">رمز عبور فعلی</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bx bx-lock-alt"></i></span>
            <input id="update_password_current_password" name="current_password" type="password"
                   class="form-control" autocomplete="current-password">
        </div>
        <x-input-error :messages="$errors->updatePassword->get('current_password')" class="text-danger mt-1" />
    </div>

    <div class="mb-3">
        <label for="update_password_password" class="form-label">رمز عبور جدید</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bx bx-key"></i></span>
            <input id="update_password_password" name="password" type="password"
                   class="form-control" autocomplete="new-password">
        </div>
        <x-input-error :messages="$errors->updatePassword->get('password')" class="text-danger mt-1" />
    </div>

    <div class="mb-3">
        <label for="update_password_password_confirmation" class="form-label">تکرار رمز عبور</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bx bx-key"></i></span>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                   class="form-control" autocomplete="new-password">
        </div>
        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="text-danger mt-1" />
    </div>

    <div class="d-flex justify-content-end align-items-center">
        <button disabled class="btn btn-primary btn-sm" type="submit">
            ذخیره
            <i class="bx bx-save display-middle me-1"></i>
        </button>

        @if (session('status') === 'password-updated')
            <span
                x-data="{ show: true }"
                x-show="show"
                x-transition
                x-init="setTimeout(() => show = false, 2000)"
                class="ms-3 text-success ">
                ذخیره شد
                <i class="bx bx-check-circle display-middle me-1"></i>
            </span>
        @endif
    </div>
</form>
