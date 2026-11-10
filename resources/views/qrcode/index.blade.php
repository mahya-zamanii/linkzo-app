@extends('layouts.master')

@section('title', 'ساخت QRCode')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-gradient-primary text-black d-flex align-items-center rounded-top-4">
                        <i data-feather="grid" class="me-2"></i>
                        <h5 class="mb-0 fw-bold">QRCode ساز</h5>
                    </div>

                    <div class="card-body">
                        {{-- فرم ساخت QR --}}
                        <form action="{{ route('qrcode.generate') }}" method="POST" class="mb-4">
                            @csrf
                            <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden">
                            <span class="input-group-text bg-light border-0 px-4 padding-link">
                                <i data-feather="link" class="text-primary"></i>
                            </span>
                                <input type="text" name="url" class="form-control border-0 px-3"
                                       placeholder="لینک خود را وارد کنید..." required>
                                <button class="btn btn-primary px-4 d-flex align-items-center" type="submit">
                                    <span>بساز QR</span>
                                    <i data-feather="grid" class="me-1"></i>
                                </button>
                            </div>
                            @error('url')
                            <div class="text-danger mt-2 small">{{ $message }}</div>
                            @enderror
                        </form>

                        {{-- نمایش نتیجه QR --}}
                        @isset($url)
                            <div class="card shadow-sm border-0 rounded-3 mt-4 text-center">
                                <div class="card-body">
                                    <h5 class="fw-bold mb-3">نتیجه برای آدرس:</h5>

                                    <p class="text-muted mb-3" data-bs-toggle="tooltip" title="{{ $url }}">
                                        {{ \Illuminate\Support\Str::limit($url, 60, '...') }}
                                        <button style="padding: 0.6rem 0.6rem;" class="btn btn-sm btn-outline-primary rounded-circle ms-2 copy-btn" data-link="{{ $url }}" title="کپی لینک">
                                            <i data-feather="copy" class="icon-14"></i>
                                        </button>
                                    </p>

                                    {{-- ✅ SVG را مستقیم در صفحه رندر می‌کنیم؛ بدون imagick و بدون 404 --}}
                                    @isset($qrSvg)
                                        <div class="d-flex justify-content-center mb-3">
                                            <div style="width:250px;height:250px">{!! $qrSvg !!}</div>
                                        </div>
                                    @endisset

                                    {{-- دکمه‌های دانلود و مشاهده در تب جدید (دو مسیر جدا) --}}
                                    <div class="d-flex justify-content-center gap-2">
                                        <a class="btn btn-outline-secondary display-align padding-link rounded-pill" href="{{ route('qrcode.download', ['url' => $url]) }}">
                                            <span>دانلود تصویر (SVG)</span>
                                            <i data-feather="download" class="me-1"></i>
                                        </a>
                                        <a class="btn btn-outline-dark display-align padding-link rounded-pill" href="{{ route('qrcode.image', ['url' => $url]) }}" target="_blank" rel="noopener">
                                            <span>باز کردن در تب جدید</span>
                                            <i data-feather="external-link" class="me-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endisset
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Bootstrap tooltips
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));

            // Copy link
            document.querySelectorAll('.copy-btn').forEach(btn => {
                btn.addEventListener('click', async () => {
                    const text = btn.getAttribute('data-link');
                    try {
                        await navigator.clipboard.writeText(text);
                        showToast('لینک با موفقیت کپی شد!', 'success');
                    } catch {
                        const ta = document.createElement('textarea');
                        ta.value = text; ta.style.position = 'fixed'; ta.style.opacity = '0';
                        document.body.appendChild(ta); ta.select(); document.execCommand('copy'); ta.remove();
                        showToast('لینک با موفقیت کپی شد!', 'success');
                    }
                });
            });

            function showToast(message, type='success') {
                const toastHTML = `
            <div class="toast align-items-center text-white bg-${type} border-0 shadow-lg" role="alert"
                 style="width: fit-content; font-weight: 600; animation: slideIn .3s ease-in-out;">
                <div class="d-flex align-items-center">
                    <div class="toast-body d-flex align-items-center font-link">${message}</div>
                    <button type="button" class="btn-close btn-close-red me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>`;
                const container = document.createElement('div');
                container.className = 'position-fixed bottom-0 end-0 p-3';
                container.style.zIndex = '1055';
                container.innerHTML = toastHTML;
                document.body.appendChild(container);
                const toast = new bootstrap.Toast(container.querySelector('.toast'), {animation:true, autohide:true, delay:4000});
                toast.show();
                container.querySelector('.toast').addEventListener('hidden.bs.toast', () => container.remove());
            }

            feather.replace();
        });

        const style = document.createElement('style');
        style.innerHTML = `
@keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
.toast { border-radius: 8px; font-family: 'Vazirmatn', sans-serif; }
.btn-close-red {
  background: transparent url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ff0000'%3e%3cpath d='M.293.293a1 1 0 011.414 0L8 6.586 14.293.293a1 1 0 111.414 1.414L9.414 8l6.293 6.293a1 1 0 01-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 01-1.414-1.414L6.586 8 .293 1.707A1 1 0 01.293.293z'/%3e%3c/svg%3e") center/1em auto no-repeat;
  opacity: 1;
}
.btn-close-red:hover { opacity: .7; }
.icon-14 { width: 14px; height: 14px; }
`;
        document.head.appendChild(style);
    </script>
@endpush
