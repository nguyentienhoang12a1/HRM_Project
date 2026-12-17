/**
 * Kịch bản tương tác giao diện Đăng nhập & Khôi phục mật khẩu:
 * - Chuyển đổi Xem / Ẩn mật khẩu cho các ô nhập liệu bảo mật
 * - Cập nhật đồng hồ thời gian thực theo múi giờ chuẩn Việt Nam (Asia/Ho_Chi_Minh, GMT+7)
 */
(function () {
    const EYE_OPEN_SVG = `<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
    </svg>`;

    const EYE_CLOSED_SVG = `<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
    </svg>`;

    function bindPasswordToggle(btn, input) {
        if (!btn || !input || btn.dataset.toggleBound === '1') {
            return;
        }
        btn.dataset.toggleBound = '1';

        btn.addEventListener('click', function () {
            const willShow = input.type === 'password';
            input.type = willShow ? 'text' : 'password';
            btn.setAttribute('aria-pressed', willShow ? 'true' : 'false');
            btn.setAttribute('title', willShow ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
            btn.innerHTML = willShow ? EYE_OPEN_SVG : EYE_CLOSED_SVG;
        });
    }

    function initLoginEnhancements() {
        const mainToggle = document.getElementById('togglePassword');
        const mainInput = document.getElementById('password');
        bindPasswordToggle(mainToggle, mainInput);

        document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
            const targetId = btn.getAttribute('data-toggle-password');
            const targetInput = targetId ? document.getElementById(targetId) : null;
            bindPasswordToggle(btn, targetInput);
        });

        const clockEl = document.getElementById('vn-login-clock');
        if (clockEl) {
            const updateVnClock = () => {
                const now = new Date();
                const dateStr = new Intl.DateTimeFormat('vi-VN', {
                    timeZone: 'Asia/Ho_Chi_Minh',
                    weekday: 'long',
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                }).format(now);
                const timeStr = new Intl.DateTimeFormat('vi-VN', {
                    timeZone: 'Asia/Ho_Chi_Minh',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false,
                }).format(now);
                clockEl.textContent = `${timeStr} • ${dateStr} (GMT+7)`;
            };
            updateVnClock();
            setInterval(updateVnClock, 1000);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initLoginEnhancements);
    } else {
        initLoginEnhancements();
    }
})();
