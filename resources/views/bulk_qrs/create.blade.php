@extends('layouts.master')
@section('title','آپلود فایل QR انبوه')

@section('content')
    <div class="container-fluid">
        <div class="row"><div class="col-sm-12">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-gradient-primary text-black d-flex align-items-center rounded-top-4">
                        <i data-feather="upload" class="me-2"></i>
                        <h5 class="mb-0 fw-bold">آپلود فایل (Excel/CSV)</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('bulk-qrs.store') }}" method="POST" enctype="multipart/form-data" class=";;//mb-4">
                            @csrf
                            @error('file') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark">عنوان دسته (اجباری)</label>
                                <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden">
                                    <span class="input-group-text bg-light border-0 px-4 padding-link"><i data-feather="type" class="text-primary"></i></span>
                                    <input type="text" name="title" class="form-control border-0 px-3" placeholder="عنوان دسته" required value="{{ old('title') }}">
                                </div>
                                @error('title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div>
                                <label class="form-label fw-bold text-dark">فایل Excel/CSV (ستون‌ها: title, url)</label>
                                <div style="box-shadow: none; padding: 1rem 0 !important; margin: 0;" class="card border-0 rounded-3 p-4 bg-white">
                                    <div class="input-group align-items-center mb-3">
                                        <label class="btn btn-outline-primary rounded-pill px-4 py-2 me-3 fw-medium display-align" for="file-upload">
                                            <i data-feather="upload" class="me-2"></i>
                                            <span>انتخاب فایل</span>
                                            <input type="file" id="file-upload" name="file" class="d-none" accept=".xlsx,.xls,.csv,.txt" required onchange="updateFileName(this)">
                                        </label>
                                        <span id="file-name" class="text-muted small fw-medium truncate" style="max-width: 200px;">
                                            هیچ فایلی انتخاب نشده
                                        </span>
                                    </div>
                                    <div class="small text-muted d-flex align-items-center">
                                        <i data-feather="info" class="me-2 text-primary"></i>
                                        نمونه قالب CSV:
                                        <a href="{{ url('assets/bulk_qr_template.csv') }}" class="link-primary text-decoration-none ms-2 display-align">
                                            <span>دانلود نمونه</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button class="btn btn-primary px-4 py-2 d-flex align-items-center rounded-pill shadow-sm fw-medium" type="submit">
                                    شروع پردازش
                                    <i data-feather="play" class="me-1"></i>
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
        function updateFileName(input) {
            const fileNameSpan = document.getElementById('file-name');
            if (input.files.length > 0) {
                fileNameSpan.textContent = input.files[0].name;
                fileNameSpan.classList.add('text-primary', 'fw-bold');
            } else {
                fileNameSpan.textContent = 'هیچ فایلی انتخاب نشده';
                fileNameSpan.classList.remove('text-primary', 'fw-bold');
            }
        }
    </script>
@endpush
