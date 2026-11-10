<form method="post" action="{{ route('profile.update') }}">
    @csrf
    @method('patch')

    <div class="mb-3">
        <label for="name" class="form-label">نام</label>
        <div class="input-group">
            <span class="input-group-text"><i class='bx bx-user'></i></span>
            <input type="text" id="name" name="name"
                   value="{{ old('name', $user->name) }}"
                   class="form-control @error('name') is-invalid @enderror"
                   required autofocus autocomplete="name">
        </div>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">ایمیل</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bx bx-envelope"></i></span>
            <input type="email" id="email" name="email"
                   value="{{ old('email', $user->email) }}"
                   class="form-control @error('email') is-invalid @enderror"
                   required autocomplete="username">
        </div>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
        <div class="mb-3">
            <p class="text-muted">
                ایمیل شما تأیید نشده است.
                <i class="bx bx-error-circle display-middle me-1"></i>
                <button form="send-verification" class="btn btn-link p-0 m-0 align-baseline">
                    برای ارسال دوباره لینک تأیید کلیک کنید
                </button>
            </p>
            <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                @csrf
            </form>

            @if (session('status') === 'verification-link-sent')
                <p class="text-success">
                    لینک تأیید جدید به ایمیل شما ارسال شد
                    <i class="bx bx-check-circle display-middle me-1"></i>
                </p>
            @endif
        </div>
    @endif

    <div class="d-flex justify-content-end">
        <button disabled type="submit" class="btn btn-primary btn-sm">
            ذخیره
            <i class="bx bx-save display-middle me-1"></i>
        </button>
    </div>
</form>
