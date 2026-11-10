<div>
    <p class="mb-3 text-muted">
        با حذف حساب، تمام داده‌های شما برای همیشه پاک می‌شوند. لطفاً ابتدا از اطلاعات مهم نسخه پشتیبان تهیه کنید.
    </p>

    <!-- دکمه باز کردن فرم حذف -->
    <button disabled type="button" class="btn btn-danger btn-sm w-100" id="showDeleteFormBtn">
        حذف حساب کاربری
        <i class="bx bx-trash display-middle me-1"></i>
    </button>

    <!-- باکس حذف حساب (تولید داینامیک) -->
    <div id="deleteAccountOverlay" style="display: none;"></div>
    <div id="deleteAccountBox" style="display: none;">
        <div class="delete-account-container">
            <div class="delete-account-card">
                <div class="delete-account-header">
                    <div class="delete-icon">
                        <i class="bx bx-error-circle"></i>
                    </div>
                    <h4 class="delete-title">حذف حساب کاربری</h4>
                    <button type="button" class="delete-close" id="closeDeleteBox">
                        <i class="bx bx-x"></i>
                    </button>
                </div>

                <div class="delete-account-body">
                    <p class="warning-text">
                        ⚠️ هشدار: این عمل غیرقابل بازگشت است!
                    </p>
                    <p class="description-text" style="font-weight: bold">
                        تمام اطلاعات شما (لینک‌ها، QR کدها، بیوگرافی و ...) برای همیشه پاک می‌شوند.
                        لطفاً برای تایید، رمز عبور خود را وارد کنید.
                    </p>

                    <form method="post" action="{{ route('profile.destroy') }}" id="deleteAccountForm">
                        @csrf
                        @method('DELETE')

                        <div class="form-group">
                            <label for="delete_password" style="font-weight: bold;" class="form-label">
                                <i class="bx bx-lock-alt"></i> رمز عبور
                            </label>
                            <div class="password-input-wrapper">
                                <input id="delete_password" name="password" type="password" class="form-control"
                                       placeholder="رمز عبور خود را وارد کنید" required autocomplete="off">
                                <button type="button" class="toggle-password" data-target="delete_password">
                                    <i class="bx bx-show"></i>
                                </button>
                            </div>
                            <div class="error-message" id="passwordError" style="display: none;"></div>
                            @if($errors->userDeletion->get('password'))
                                <div class="text-danger mt-1">
                                    {{ implode(', ', $errors->userDeletion->get('password')) }}
                                </div>
                            @endif
                        </div>

                        <div class="delete-account-footer">
                            <button type="button" class="btn-cancel" id="cancelDeleteBtn">
                                انصراف
                            </button>
                            <button type="submit" class="btn-delete" style="font-weight: bold">
                                <i class="bx bx-trash"></i>
                                حذف حساب
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('style')
<style>
    /* استایل‌های باکس حذف حساب */
    #deleteAccountOverlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(4px);
        z-index: 9998;
        animation: fadeIn 0.3s ease;
    }

    #deleteAccountBox {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999;
        width: 90%;
        max-width: 500px;
        animation: slideIn 0.3s ease;
    }

    .delete-account-container {
        width: 100%;
    }

    .delete-account-card {
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        direction: rtl;
    }

    .delete-account-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px 24px;
        background: linear-gradient(135deg, #dc3545, #c82333);
        color: white;
        position: relative;
    }

    .delete-icon {
        font-size: 28px;
        display: flex;
        align-items: center;
    }

    .delete-title {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 600;
        flex: 1;
    }

    .delete-close {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .delete-close:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: rotate(90deg);
    }

    .delete-close i {
        font-size: 20px;
    }

    .delete-account-body {
        padding: 24px;
    }

    .warning-text {
        color: #dc3545;
        font-weight: 600;
        margin-bottom: 12px;
        font-size: 0.9rem;
    }

    .description-text {
        color: #6c757d;
        margin-bottom: 20px;
        line-height: 1.5;
        font-size: 0.85rem;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
        font-weight: 500;
        color: #495057;
    }

    .password-input-wrapper {
        position: relative;
    }

    .password-input-wrapper input {
        width: 100%;
        padding: 10px 12px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 14px;
        transition: all 0.2s ease;
        color: var(--text-color, #333);
    }

    .password-input-wrapper input:focus {
        outline: none;
        border-color: #dc3545;
        box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
    }

    .toggle-password {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        color: #6c757d;
        font-size: 18px;
        padding: 0;
        display: flex;
        align-items: center;
    }

    .toggle-password:hover {
        color: #dc3545;
    }

    .error-message {
        color: #dc3545;
        font-size: 12px;
        margin-top: 5px;
    }

    .delete-account-footer {
        display: flex;
        gap: 12px;
        margin-top: 24px;
    }

    .btn-cancel {
        flex: 1;
        padding: 10px;
        border: 2px solid #e0e0e0;
        background: transparent;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.2s ease;
        color: #495057;
    }

    .btn-cancel:hover {
        background: #f8f9fa;
        border-color: #adb5bd;
    }

    .btn-delete {
        flex: 1;
        padding: 10px;
        background: linear-gradient(135deg, #dc3545, #c82333);
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        color: white;
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
    }

    .btn-delete:active {
        transform: translateY(0);
    }

    /* انیمیشن‌ها */
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translate(-50%, -45%);
        }
        to {
            opacity: 1;
            transform: translate(-50%, -50%);
        }
    }

    /* حالت دارک مود */
    @media (prefers-color-scheme: dark) {
        .delete-account-card {
            background: #ffffff;
        }

        .password-input-wrapper input {
            background: #ffffff;
            border-color: #dc3545;
            color: #e0e0e0;
        }

        .btn-cancel {
            color: #000000;
            font-weight: bold;
            border-color: #dc3545;
        }

        .btn-cancel:hover {
            color: #ffffff;
            background: #dc3545;
            border-color: #dc3545;
        }

        .description-text {
            color: #a0a0b0;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    (function() {
        // المنت‌ها
        const showBtn = document.getElementById('showDeleteFormBtn');
        const overlay = document.getElementById('deleteAccountOverlay');
        const box = document.getElementById('deleteAccountBox');
        const closeBtn = document.getElementById('closeDeleteBox');
        const cancelBtn = document.getElementById('cancelDeleteBtn');
        const form = document.getElementById('deleteAccountForm');

        // نمایش باکس
        function showDeleteBox() {
            overlay.style.display = 'block';
            box.style.display = 'block';
            document.body.style.overflow = 'hidden';

            // فوکوس روی فیلد پسورد
            setTimeout(() => {
                const passwordInput = document.getElementById('delete_password');
                if(passwordInput) passwordInput.focus();
            }, 100);
        }

        // مخفی کردن باکس
        function hideDeleteBox() {
            overlay.style.display = 'none';
            box.style.display = 'none';
            document.body.style.overflow = '';

            // پاک کردن خطاها
            const passwordError = document.getElementById('passwordError');
            if(passwordError) passwordError.style.display = 'none';
        }

        // نمایش خطا
        function showError(message) {
            const errorEl = document.getElementById('passwordError');
            if(errorEl) {
                errorEl.textContent = message;
                errorEl.style.display = 'block';
                setTimeout(() => {
                    errorEl.style.display = 'none';
                }, 3000);
            }
        }

        // اعتبارسنجی ساده سمت کلاینت
        function validateForm() {
            const password = document.getElementById('delete_password').value;
            if(!password.trim()) {
                showError('لطفاً رمز عبور خود را وارد کنید');
                return false;
            }
            return true;
        }

        // رویدادها
        if(showBtn) {
            showBtn.addEventListener('click', showDeleteBox);
        }

        if(closeBtn) {
            closeBtn.addEventListener('click', hideDeleteBox);
        }

        if(cancelBtn) {
            cancelBtn.addEventListener('click', hideDeleteBox);
        }

        if(overlay) {
            overlay.addEventListener('click', hideDeleteBox);
        }

        // نمایش/مخفی کردن رمز عبور
        const toggleBtns = document.querySelectorAll('.toggle-password');
        toggleBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                if(input) {
                    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                    input.setAttribute('type', type);
                    const icon = this.querySelector('i');
                    if(icon) {
                        icon.classList.toggle('bx-show');
                        icon.classList.toggle('bx-hide');
                    }
                }
            });
        });

        // اعتبارسنجی قبل از ارسال
        if(form) {
            form.addEventListener('submit', function(e) {
                if(!validateForm()) {
                    e.preventDefault();
                }
            });
        }

        // کلید ESC برای بستن
        document.addEventListener('keydown', function(e) {
            if(e.key === 'Escape' && box && box.style.display === 'block') {
                hideDeleteBox();
            }
        });
    })();
</script>
@endpush
