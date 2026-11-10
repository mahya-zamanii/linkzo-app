@extends('layouts.blank')
@section('title', 'لینک غیرفعال')

@section('content')
    <div class="container py-5 text-center">
        <div class="card shadow border-0 rounded-4 mx-auto" style="max-width:520px">
            <div class="card-body">
                <h5 class="fw-bold mb-2">این لینک توسط صاحب آن غیرفعال شده است</h5>
                <p class="text-muted">کد: {{ $link->short_code }}</p>
            </div>
        </div>
    </div>
@endsection
