var myElement = document.getElementById('simple-bar');
new SimpleBar(myElement, {
    autoHide: false
});

// preloder JS
document.addEventListener("DOMContentLoaded", function () {
    const preloader = document.querySelector(".preloder-linkzo");
    window.onload = function () {
        preloader.style.display = "none";
    };
    setTimeout(() => {
        preloader.style.display = "none";
    }, 3000);
});

 // برای قرارگیری دکمه اطلاعات در بیرون کارت
document.addEventListener('DOMContentLoaded', function() {
    // فعال‌سازی popover برای دکمه‌های اطلاعات
    var popoverTriggerList = [].slice.call(document.querySelectorAll('.btn-owner-info'));
    popoverTriggerList.forEach(function (popoverTriggerEl) {
        var popover = new bootstrap.Popover(popoverTriggerEl, {
            trigger: 'click',
            html: true,
            placement: 'right',
            container: 'body'
        });
        // بستن popover با کلیک بیرون
        document.addEventListener('click', function(e) {
            if (!popoverTriggerEl.contains(e.target)) {
                popover.hide();
            }
        });
    });
    // رفرش آیکون‌ها (در صورت استفاده از feather)
    if (typeof feather !== 'undefined') feather.replace();
});
