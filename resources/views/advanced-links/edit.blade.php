@extends('layouts.master')
@section('title', 'ویرایش لینک پیشرفته')

@section('content')
    <div class="container-fluid">
        <div class="row"><div class="col-sm-12">
                <div class="card shadow-sm border-0 rounded-4">

                    <div class="card-header bg-gradient-primary text-black d-flex align-items-center rounded-top-4">
                        <i data-feather="grid" class="me-2"></i>
                        <h5 class="mb-0 fw-bold">ویرایش لینک: {{ $link->short_code }}</h5>
                    </div>

                    <!-- نمایش خطاها -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-4 mb-4" role="alert">
                            <strong class="d-block mb-2">⚠️ خطا! لطفاً موارد زیر را بررسی کنید:</strong>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="بستن"></button>
                        </div>
                    @endif

                    <form action="{{ route('advanced-links.update',$link) }}" method="POST" class="card-body">
                        @csrf @method('PATCH')
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label">آدرس اصلی</label>
                                <input type="url" name="original_url" class="form-control" value="{{ old('original_url',$link->original_url) }}" required>
                                @error('original_url') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">کد کوتاه</label>
                                <input type="text" name="short_code" class="form-control" value="{{ old('short_code',$link->short_code) }}">
                                @error('short_code') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">توضیحات</label>
                                <textarea name="description" class="form-control" rows="3" maxlength="255">{{ old('description',$link->description) }}</textarea>
                            </div>

                            <div class="col-md-4 form-check form-switch">
                                <input class="form-check-input me-2" type="checkbox" id="is_active" name="is_active" {{ old('is_active',$link->is_active)?'checked':'' }}>
                                <label class="form-check-label fw-semibold" for="is_active">فعال</label>
                            </div>

                            <div class="col-12"><hr></div>

                            <div class="col-md-4 form-check form-switch">
                                <input class="form-check-input me-2" type="checkbox" id="is_protected" name="is_protected" {{ old('is_protected',$link->is_protected)?'checked':'' }}>
                                <label class="form-check-label fw-semibold" for="is_protected">رمزدار</label>
                            </div>
                            <div class="col-md-8" id="password_wrap" style="display:none;">
                                <div class="input-group">
                                    <span style="background-color: #1e2f65;" class="input-group-text text-white border-0"><i data-feather="lock"></i></span>
                                    <input type="password" name="password" id="password" class="form-control" placeholder="(اختیاری) رمز جدید">
                                    <button type="button" class="btn btn-outline-secondary" id="togglePass">نمایش</button>
                                </div>
                                <div class="form-text">اگر خالی بگذارید، رمز فعلی حفظ می‌شود.</div>
                                @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4 form-check form-switch">
                                <input class="form-check-input me-2" type="checkbox" id="is_expires" name="is_expires" {{ old('is_expires', $link->expire_at ? true:false)?'checked':'' }}>
                                <label class="form-check-label fw-semibold" for="is_expires">زمان‌دار</label>
                            </div>
                            <div class="col-md-8" id="expire_wrap" style="display:none;">
                                @php $mode = old('expire_mode', $link->expire_mode ?? 'date'); @endphp
                                <div class="d-flex flex-wrap gap-3 align-items-center">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="expire_mode" id="expire_mode_date" value="date" {{ $mode==='date'?'checked':'' }}>
                                        <label class="form-check-label" for="expire_mode_date">تا تاریخ</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="expire_mode" id="expire_mode_duration" value="duration" {{ $mode==='duration'?'checked':'' }}>
                                        <label class="form-check-label" for="expire_mode_duration">مدت زمان</label>
                                    </div>

                                    <div id="expire_date_group">
                                        <input type="datetime-local" name="expire_at" class="form-control" value="{{ old('expire_at', optional($link->expire_at)->format('Y-m-d\TH:i')) }}">
                                    </div>
                                    <div id="expire_duration_group" class="d-flex gap-2" style="display:none;">
                                        <input type="number" min="0" name="expire_days" class="form-control" placeholder="روز" value="{{ old('expire_days', $link->expire_days) }}">
                                        <input type="number" min="0" name="expire_hours" class="form-control" placeholder="ساعت" value="{{ old('expire_hours', $link->expire_hours) }}">
                                        <input type="number" min="0" name="expire_minutes" class="form-control" placeholder="دقیقه" value="{{ old('expire_minutes', $link->expire_minutes) }}">
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="mt-4 d-flex justify-content-end">
                            <a href="{{ route('advanced-links.index') }}" class="btn btn-outline-secondary me-2">انصراف</a>
                            <button class="btn btn-primary px-4 d-flex align-items-center" type="submit">
                                <span>ذخیره</span><i data-feather="save" class="me-1"></i>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', ()=>{
    const isProtected = document.getElementById('is_protected');
    const passWrap = document.getElementById('password_wrap');
    const isExpires = document.getElementById('is_expires');
    const expireWrap = document.getElementById('expire_wrap');
    const modeDate = document.getElementById('expire_mode_date');
    const modeDur  = document.getElementById('expire_mode_duration');
    const grpDate  = document.getElementById('expire_date_group');
    const grpDur   = document.getElementById('expire_duration_group');
    const togglePass = document.getElementById('togglePass');
    const passInput  = document.getElementById('password');

    function syncProtected(){ passWrap.style.display = isProtected.checked ? 'block':'none'; }
    function syncExpire(){
        const on = isExpires.checked; expireWrap.style.display = on ? 'block':'none';
        if(!on) return;
        if (modeDate.checked){ grpDate.style.display='block'; grpDur.style.display='none'; }
        else { grpDate.style.display='none'; grpDur.style.display='block'; }
    }
    [isProtected,isExpires,modeDate,modeDur].forEach(el=> el && el.addEventListener('change', ()=>{syncProtected();syncExpire();}));
    if (togglePass && passInput){
        togglePass.addEventListener('click', ()=>{
            const t = passInput.getAttribute('type')==='password'?'text':'password';
            passInput.setAttribute('type',t); togglePass.textContent = (t==='password')?'نمایش':'مخفی';
        });
    }
    syncProtected(); syncExpire();
    feather.replace();
});
</script>
@endpush
