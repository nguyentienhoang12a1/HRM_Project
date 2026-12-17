<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Máy Chấm Công FaceID</title>
    <!-- Nạp CSS riêng từ thư mục public/css nội bộ -->
    <link rel="stylesheet" href="/css/cham_cong.css">
    <!-- Ưu tiên nạp face-api.min.js nội bộ; nếu không có file trên máy thì tự động tải từ CDN online -->
    <script defer src="/js/face-api.min.js"
        onerror="this.onerror=null; this.src='https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js';">
    </script>
</head>

<body>

    <header>
        <div class="brand">
            <div class="dot"></div>
            <div>
                <div class="title">MÁY CHẤM CÔNG FACEID</div>
                <div id="clock-display" class="clock">--:--:-- • --/--/----</div>
            </div>
        </div>

        <!-- Chỉ hiện khi Admin/HR quét mặt xác thực và tự ẩn sau 5 giây -->
        <div class="nav-actions">
            <a id="btn-admin-register" href="/cham-cong/dang-ky-faceid" class="btn-nav btn-admin hidden">
                + Đăng ký FaceID
            </a>
            <a id="btn-admin-history" href="/lich-su-cham-cong" class="btn-nav hidden">
                📋 Lịch sử (<span id="admin-countdown">5</span>s)
            </a>
        </div>
    </header>

    <main>
        <video id="video" autoplay muted playsinline></video>

        <div class="guide-wrap">
            <div id="face-frame" class="face-frame">
                <span class="corner tl"></span>
                <span class="corner tr"></span>
                <span class="corner bl"></span>
                <span class="corner br"></span>
                <div class="scan-bar"></div>
            </div>
        </div>

        <div class="badge-wrap">
            <div id="ai-badge" class="ai-badge">📷 Đang mở camera...</div>
        </div>

        <!-- Hiển thị thông báo lỗi nếu bị đá về từ trang quản trị do hết 5s -->
        @if (session('error'))
            <div id="session-alert" class="toast err">
                <div class="toast-icon">!</div>
                <div>
                    <div class="toast-title">Hết hạn quyền quản trị</div>
                    <div class="toast-sub">{{ session('error') }}</div>
                </div>
            </div>
        @endif

        <div id="result-toast" class="toast hidden">
            <div id="toast-icon" class="toast-icon">✓</div>
            <div>
                <div id="toast-title" class="toast-title"></div>
                <div id="toast-sub" class="toast-sub"></div>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-inner">
            <div class="info-box">
                <div>
                    <div class="info-label">Nhân viên nhận diện</div>
                    <div id="detected-name" class="info-name">Đưa khuôn mặt vào khung hình...</div>
                </div>
                <span id="detected-code" class="info-code">---</span>
            </div>

            <div class="btn-grid">
                <button type="button" id="btn-checkin" onclick="submitAttendance('in')" disabled
                    class="btn-action btn-in">
                    📥 CHECK-IN (VÀO)
                </button>
                <button type="button" id="btn-checkout" onclick="submitAttendance('out')" disabled
                    class="btn-action btn-out">
                    📤 CHECK-OUT (RA)
                </button>
            </div>
        </div>
    </footer>

    <script>
        const video = document.getElementById('video');
        const aiBadge = document.getElementById('ai-badge');
        const faceFrame = document.getElementById('face-frame');
        const detectedNameEl = document.getElementById('detected-name');
        const detectedCodeEl = document.getElementById('detected-code');
        const btnCheckin = document.getElementById('btn-checkin');
        const btnCheckout = document.getElementById('btn-checkout');
        const btnAdminRegister = document.getElementById('btn-admin-register');
        const btnAdminHistory = document.getElementById('btn-admin-history');
        const adminCountdownEl = document.getElementById('admin-countdown');

        let faceMatcher = null;
        let currentEmployee = null;
        let isProcessingScan = false;
        let isSubmitting = false;
        let lastVerifiedAdminCode = null;
        let missedFrames = 0;
        let adminButtonTimer = null;
        let adminCountdownInterval = null;

        // Tự động ẩn thông báo lỗi session('error') sau 4 giây
        const sessionAlert = document.getElementById('session-alert');
        if (sessionAlert) {
            setTimeout(() => sessionAlert.classList.add('hidden'), 4000);
        }

        // Cập nhật đồng hồ thời gian thực trên header mỗi giây
        setInterval(() => {
            const now = new Date();
            document.getElementById('clock-display').textContent =
                now.toLocaleTimeString('vi-VN') + ' • ' + now.toLocaleDateString('vi-VN');
        }, 1000);

        // Nạp 3 mô hình AI từ đường dẫn chỉ định (cục bộ hoặc CDN online)
        async function loadAiModels(baseUrl) {
            await Promise.all([
                faceapi.nets.tinyFaceDetector.loadFromUri(baseUrl),
                faceapi.nets.faceLandmark68TinyNet.loadFromUri(baseUrl),
                faceapi.nets.faceRecognitionNet.loadFromUri(baseUrl)
            ]);
        }

        // Khởi tạo hệ thống: mở camera, ưu tiên nạp AI từ /models (thiếu thì tự tải CDN online)
        async function initApp() {
            try {
                await startCamera();

                if (typeof faceapi === 'undefined') {
                    throw new Error('Không thể tải thư viện face-api.js');
                }

                aiBadge.textContent = '⏳ Đang nạp AI nhận diện...';

                const LOCAL_MODEL_URL = '/models';
                const CDN_MODEL_URL = 'https://raw.githubusercontent.com/justadudewhohacks/face-api.js/master/weights';

                const dbPromise = loadFaceDatabase();

                try {
                    // Ưu tiên 1: Nạp mô hình từ thư mục /models nội bộ
                    await Promise.all([loadAiModels(LOCAL_MODEL_URL), dbPromise]);
                } catch (localErr) {
                    // Ưu tiên 2: Nếu thiếu file trên máy thì tự động chuyển sang tải online từ GitHub CDN
                    console.warn('Không tìm thấy model nội bộ, chuyển sang tải online:', localErr);
                    aiBadge.textContent = '🌐 Đang tải mô hình AI online...';
                    await Promise.all([loadAiModels(CDN_MODEL_URL), dbPromise]);
                }

                aiBadge.textContent = '✅ Sẵn sàng quét khuôn mặt';
                aiBadge.className = 'ai-badge ok';

                setInterval(scanFaceLoop, 450);
            } catch (err) {
                console.error(err);
                aiBadge.textContent = '❌ Lỗi: ' + (err.message || 'Kiểm tra quyền Camera / HTTPS');
                aiBadge.className = 'ai-badge err';
            }
        }

        // Lấy danh sách vector khuôn mặt (128 chiều) của nhân viên từ API và tạo bộ so khớp FaceMatcher
        async function loadFaceDatabase() {
            const res = await fetch('/cham-cong/face-database');
            if (!res.ok) throw new Error('Không tải được DB khuôn mặt');
            const data = await res.json();

            const labeledDescriptors = [];
            for (const emp of data) {
                let vec = emp.face_vector;
                if (typeof vec === 'string') {
                    try {
                        vec = JSON.parse(vec);
                    } catch (e) {
                        continue;
                    }
                }
                if (Array.isArray(vec) && vec.length === 128) {
                    labeledDescriptors.push(
                        new faceapi.LabeledFaceDescriptors(
                            emp.ma_nhan_vien + '|' + emp.ho_ten,
                            [new Float32Array(vec)]
                        )
                    );
                }
            }

            if (!labeledDescriptors.length) {
                throw new Error('Chưa có nhân viên nào đăng ký FaceID');
            }

            faceMatcher = new faceapi.FaceMatcher(labeledDescriptors, 0.56);
        }

        // Xin quyền mở camera trước của thiết bị ở độ phân giải 480x360 để tối ưu tốc độ xử lý
        async function startCamera() {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                throw new Error('Trình duyệt chặn Camera do chưa dùng HTTPS');
            }
            const stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: 'user',
                    width: {
                        ideal: 480
                    },
                    height: {
                        ideal: 360
                    }
                },
                audio: false
            });
            video.srcObject = stream;
            return new Promise(resolve => {
                video.onloadedmetadata = () => {
                    video.play();
                    resolve();
                };
            });
        }

        // Vòng lặp quét khuôn mặt định kỳ: nhận diện nhân viên, mở khóa nút chấm công và kiểm tra quyền Admin
        async function scanFaceLoop() {
            if (isProcessingScan || !faceMatcher || video.readyState < 2) return;
            isProcessingScan = true;

            try {
                const options = new faceapi.TinyFaceDetectorOptions({
                    inputSize: 256,
                    scoreThreshold: 0.35
                });
                const detection = await faceapi
                    .detectSingleFace(video, options)
                    .withFaceLandmarks(true)
                    .withFaceDescriptor();

                if (detection) {
                    missedFrames = 0;
                    const bestMatch = faceMatcher.findBestMatch(detection.descriptor);

                    if (bestMatch.label !== 'unknown') {
                        const [maNv, hoTen] = bestMatch.label.split('|');
                        currentEmployee = {
                            ma_nhan_vien: maNv,
                            ho_ten: hoTen
                        };

                        detectedNameEl.textContent = hoTen;
                        detectedNameEl.className = 'info-name matched';
                        detectedCodeEl.textContent = maNv;
                        faceFrame.classList.add('matched');

                        aiBadge.textContent = `🎯 Đã nhận diện: ${hoTen}`;
                        aiBadge.className = 'ai-badge ok';

                        btnCheckin.disabled = false;
                        btnCheckout.disabled = false;

                        if (lastVerifiedAdminCode !== maNv) {
                            lastVerifiedAdminCode = maNv;
                            checkAdminRole(maNv);
                        }
                    } else {
                        aiBadge.textContent = '⚠️ Khuôn mặt chưa đăng ký';
                        aiBadge.className = 'ai-badge warn';
                        resetDetectedState('Khuôn mặt chưa đăng ký');
                    }
                } else {
                    missedFrames++;
                    if (missedFrames >= 3) {
                        lastVerifiedAdminCode = null;
                        aiBadge.textContent = '📷 Đưa khuôn mặt vào giữa khung xanh';
                        aiBadge.className = 'ai-badge';
                        resetDetectedState('Đưa khuôn mặt vào khung hình...');
                    }
                }
            } catch (e) {} finally {
                isProcessingScan = false;
            }
        }

        // Đặt lại giao diện về trạng thái chờ mặc định và khóa 2 nút Check-in/Check-out
        function resetDetectedState(message) {
            currentEmployee = null;
            detectedNameEl.textContent = message;
            detectedNameEl.className = 'info-name';
            detectedCodeEl.textContent = '---';
            faceFrame.classList.remove('matched');
            btnCheckin.disabled = true;
            btnCheckout.disabled = true;
        }

        // Gọi API kiểm tra quyền Admin/HR; nếu hợp lệ thì hiển thị 2 nút quản trị kèm đếm ngược 5 giây
        async function checkAdminRole(maNv) {
            try {
                const res = await fetch('/cham-cong/verify-admin', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        ma_nhan_vien: maNv
                    })
                });
                const data = await res.json();

                clearTimeout(adminButtonTimer);
                clearInterval(adminCountdownInterval);

                if (data.is_admin) {
                    let secondsLeft = 5;
                    adminCountdownEl.textContent = secondsLeft;
                    btnAdminRegister.classList.remove('hidden');
                    btnAdminHistory.classList.remove('hidden');

                    adminCountdownInterval = setInterval(() => {
                        secondsLeft--;
                        if (secondsLeft > 0) {
                            adminCountdownEl.textContent = secondsLeft;
                        } else {
                            clearInterval(adminCountdownInterval);
                        }
                    }, 1000);

                    adminButtonTimer = setTimeout(() => {
                        btnAdminRegister.classList.add('hidden');
                        btnAdminHistory.classList.add('hidden');
                    }, 5000);
                } else {
                    btnAdminRegister.classList.add('hidden');
                    btnAdminHistory.classList.add('hidden');
                }
            } catch (e) {}
        }

        // Gửi yêu cầu chấm công vào ('in') hoặc ra ('out') về máy chủ và hiển thị thông báo kết quả
        async function submitAttendance(loai) {
            if (!currentEmployee || isSubmitting) return;
            isSubmitting = true;

            btnCheckin.disabled = true;
            btnCheckout.disabled = true;

            try {
                const res = await fetch('/cham-cong/checkin', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        ma_nhan_vien: currentEmployee.ma_nhan_vien,
                        loai_cham_cong: loai
                    })
                });

                const data = await res.json();
                showToast(
                    data.success,
                    data.ho_ten || currentEmployee.ho_ten,
                    data.success ? `${data.loai} • ${data.thoi_gian}` : data.message
                );
            } catch (err) {
                showToast(false, 'Lỗi kết nối', 'Không thể đồng bộ dữ liệu về máy chủ.');
            } finally {
                setTimeout(() => {
                    isSubmitting = false;
                    if (currentEmployee) {
                        btnCheckin.disabled = false;
                        btnCheckout.disabled = false;
                    }
                }, 1500);
            }
        }

        // Hiển thị hộp thông báo nổi (Toast) trạng thái thành công hoặc lỗi trong 4 giây
        function showToast(isSuccess, title, subtitle) {
            const toast = document.getElementById('result-toast');
            const icon = document.getElementById('toast-icon');
            const titleEl = document.getElementById('toast-title');
            const subEl = document.getElementById('toast-sub');

            toast.className = isSuccess ? 'toast' : 'toast err';
            icon.textContent = isSuccess ? '✓' : '!';
            titleEl.textContent = title;
            subEl.textContent = subtitle;

            clearTimeout(window.toastTimer);
            window.toastTimer = setTimeout(() => toast.classList.add('hidden'), 4000);
        }

        // Xóa sạch trạng thái nút Admin khi người dùng bấm nút Back trên điện thoại (bfcache)
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                btnAdminRegister.classList.add('hidden');
                btnAdminHistory.classList.add('hidden');
                lastVerifiedAdminCode = null;
            }
        });

        window.addEventListener('DOMContentLoaded', initApp);
    </script>
</body>

</html>
