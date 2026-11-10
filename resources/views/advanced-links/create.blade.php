@extends('layouts.master')
@section('title', 'ساخت لینک کوتاه پیشرفته')

@section('content')
    <div class="container-fluid">
        <div class="row"><div class="col-sm-12">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-gradient-primary text-black d-flex align-items-center rounded-top-4">
                        <i data-feather="grid" class="me-2"></i>
                        <h5 class="mb-0 fw-bold">ساخت لینک کوتاه پیشرفته</h5>
                    </div>

                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                                <strong>خطا!</strong> لطفاً موارد زیر را بررسی کنید:
                                <ul class="mt-2 mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="بستن"></button>
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="بستن"></button>
                            </div>
                        @endif

                        <form action="{{ route('advanced-links.store') }}" method="POST" class="mb-4">
                            @csrf

                            <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden mb-3">
                                <span class="input-group-text bg-light border-0 px-4 padding-link">
                                  <i data-feather="link" class="text-primary"></i>
                                </span>
                                <input type="url" name="original_url" class="form-control border-0 px-3"
                                       placeholder="آدرس خود را اینجا وارد کنید..." required value="{{ old('original_url') }}">
                            </div>
                            @error('original_url') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">توضیحات (اختیاری)</label>
                                    <textarea name="description" rows="3" maxlength="255" class="form-control border-0 shadow-sm rounded-4 padding-link">{{ old('description') }}</textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">کد دلخواه (اختیاری)</label>
                                    <div class="input-group">
                                        <span style="background-color: #1e2f65;" class="input-group-text text-white border-0"><i data-feather="type"></i></span>
                                        <input type="text" name="short_code" class="form-control" placeholder="english-or-dash-123" value="{{ old('short_code') }}">
                                    </div>
                                    @error('short_code') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 d-flex align-items-end">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input me-2" type="checkbox" id="is_active" name="is_active" checked disabled>
                                        <label class="form-check-label fw-semibold" for="is_active">فعال (پیش‌فرض)</label>
                                    </div>
                                </div>

                                <div class="col-12"><hr></div>

                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input me-2" type="checkbox" id="is_protected" name="is_protected" {{ old('is_protected')?'checked':'' }}>
                                        <label class="form-check-label fw-semibold" for="is_protected">رمزدار</label>
                                    </div>
                                    <div id="password_wrap" class="mt-2" style="display:none;">
                                        <div class="input-group">
                                            <span style="background-color: #1e2f65;" class="input-group-text text-white border-0"><i data-feather="lock"></i></span>
                                            <input type="password" name="password" id="password" class="form-control" placeholder="رمز عبور">
                                            <button type="button" class="btn btn-outline-secondary" id="togglePass">نمایش</button>
                                        </div>
                                        @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input me-2" type="checkbox" id="is_expires" name="is_expires" {{ old('is_expires')?'checked':'' }}>
                                        <label class="form-check-label fw-semibold" for="is_expires">زمان‌دار</label>
                                    </div>

                                    <div id="expire_wrap" class="mt-2" style="display:none;">
                                        <div class="d-flex flex-wrap gap-3 align-items-center">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="expire_mode" id="expire_mode_date" value="date" {{ old('expire_mode','date')==='date'?'checked':'' }}>
                                                <label class="form-check-label" for="expire_mode_date">تا تاریخ</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="expire_mode" id="expire_mode_duration" value="duration" {{ old('expire_mode')==='duration'?'checked':'' }}>
                                                <label class="form-check-label" for="expire_mode_duration">مدت زمان</label>
                                            </div>

                                            <div id="expire_date_group">
                                                <input type="datetime-local" name="expire_at" class="form-control" value="{{ old('expire_at') }}">
                                            </div>

                                            <div id="expire_duration_group" class="d-flex gap-2" style="display:none;">
                                                <input type="number" min="0" name="expire_days" class="form-control" placeholder="روز" value="{{ old('expire_days') }}">
                                                <input type="number" min="0" name="expire_hours" class="form-control" placeholder="ساعت" value="{{ old('expire_hours') }}">
                                                <input type="number" min="0" name="expire_minutes" class="form-control" placeholder="دقیقه" value="{{ old('expire_minutes') }}">
                                            </div>
                                        </div>
                                        @error('expire_at') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 d-flex justify-content-end">
                                <a href="{{ route('advanced-links.index') }}" class="btn btn-outline-secondary me-2">همه لینک‌ها</a>
                                <button class="btn btn-primary px-4 d-flex align-items-center" type="submit">
                                    <span>ذخیره</span>
                                    <i data-feather="save" class="me-1"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const isProtected = document.getElementById('is_protected');
    const passWrap    = document.getElementById('password_wrap');
    const passInput   = document.getElementById('password');
    const togglePass  = document.getElementById('togglePass');

    const isExpires   = document.getElementById('is_expires');
    const expireWrap  = document.getElementById('expire_wrap');
    const modeDate    = document.getElementById('expire_mode_date');
    const modeDur     = document.getElementById('expire_mode_duration');
    const grpDate     = document.getElementById('expire_date_group');
    const grpDur      = document.getElementById('expire_duration_group');

    function syncProtectedUI(){
        const on = isProtected.checked;
        passWrap.style.display = on ? 'block' : 'none';
        if (passInput) passInput.required = on;
    }
    function syncExpireUI(){
        const on = isExpires.checked;
        expireWrap.style.display = on ? 'block' : 'none';
        if (!on) return;
        if (modeDate.checked){ grpDate.style.display='block'; grpDur.style.display='none'; }
        else { grpDate.style.display='none'; grpDur.style.display='block'; }
    }

    isProtected.addEventListener('change', syncProtectedUI);
    isExpires.addEventListener('change', syncExpireUI);
    [modeDate, modeDur].forEach(el => el && el.addEventListener('change', syncExpireUI));
    if (togglePass && passInput){
        togglePass.addEventListener('click', ()=>{
            const type = passInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passInput.setAttribute('type', type);
            togglePass.textContent = (type === 'password') ? 'نمایش' : 'مخفی';
        });
    }
    syncProtectedUI(); syncExpireUI();
    feather.replace();
});
</script>
@endpush
