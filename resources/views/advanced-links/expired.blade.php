@extends('layouts.blank')
@section('title', 'لینک منقضی شده')

@section('content')
    <div class="container py-5 text-center">
        <div class="card shadow border-0 rounded-4 mx-auto" style="max-width:520px">
            <div class="card-body">
                <h5 class="fw-bold mb-2">زمان دسترسی به این لینک به پایان رسیده است</h5>
                <p class="text-muted">کد: {{ $link->short_code }}</p>
            </div>
        </div>
    </div>
@endsection
