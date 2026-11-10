@extends('layouts.blank')
@section('title', 'ورود رمز لینک')

@section('content')
    <div class="auth-card">
        <i data-feather="lock" class="text-primary mb-3" style="width:50px;height:50px;"></i>
        <h5>این لینک رمزدار است</h5>
        <p>برای ادامه، لطفاً رمز را وارد کنید</p>

        <form method="POST" action="{{ route('advanced-links.access', $link->short_code) }}">
            @csrf
            <input type="password" name="password" class="form-control text-center mb-3" placeholder="رمز عبور" required>
            <button type="submit" class="btn btn-primary w-100">تأیید</button>

            @if($errors->any())
                <div class="alert alert-danger mt-3 py-2 small mb-0">{{ $errors->first() }}</div>
            @endif
        </form>
    </div>
@endsection
