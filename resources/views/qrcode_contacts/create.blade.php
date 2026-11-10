@extends('layouts.master')

@section('title', 'ساخت QR مخاطب')

@section('content')
    <div class="container-fluid">
        <div class="row"><div class="col-sm-12">

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-gradient-primary text-black d-flex align-items-center rounded-top-4">
                        <i data-feather="grid" class="me-2"></i>
                        <h5 class="mb-0 fw-bold">مخاطب (vCard) → QR</h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('contact-qrs.store') }}" method="POST" class="mb-4">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">عنوان (اجباری)</label>
                                    <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden">
                                        <span class="input-group-text bg-light border-0 px-4"><i data-feather="type" class="text-primary"></i></span>
                                        <input type="text" name="title" class="form-control border-0 px-3" placeholder="کارت ویزیت علی" required value="{{ old('title') }}">
                                    </div>
                                    @error('title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">نام (اجباری)</label>
                                    <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden">
                                        <span class="input-group-text bg-light border-0 px-4"><i data-feather="user" class="text-primary"></i></span>
                                        <input type="text" name="first_name" class="form-control border-0 px-3" required value="{{ old('first_name') }}">
                                    </div>
                                    @error('first_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">نام خانوادگی (اجباری)</label>
                                    <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden">
                                        <span class="input-group-text bg-light border-0 px-4"><i data-feather="user" class="text-primary"></i></span>
                                        <input type="text" name="last_name" class="form-control border-0 px-3" required value="{{ old('last_name') }}">
                                    </div>
                                    @error('last_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">شماره تلفن (اجباری)</label>
                                    <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden">
                                        <span class="input-group-text bg-light border-0 px-4"><i data-feather="phone" class="text-primary"></i></span>
                                        <input type="text" name="phone" class="form-control border-0 px-3" placeholder="+98912xxxxxxx" required value="{{ old('phone') }}">
                                    </div>
                                    @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">آدرس سایت (اختیاری)</label>
                                    <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden">
                                        <span class="input-group-text bg-light border-0 px-4"><i data-feather="link" class="text-primary"></i></span>
                                        <input type="url" name="website" class="form-control border-0 px-3" placeholder="https://example.com" value="{{ old('website') }}">
                                    </div>
                                    @error('website') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12 d-flex justify-content-end">
                                    <button class="btn btn-primary px-4 d-flex align-items-center" type="submit">
                                        <span>ذخیره و ساخت QR</span>
                                        <i data-feather="save" class="me-1"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div></div>
    </div>
@endsection
