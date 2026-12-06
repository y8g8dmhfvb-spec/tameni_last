@extends('layouts.app')

@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
@endphp

@section('title', $isArabic ? 'التحقق من رمز OTP - BCare Insurance' : 'OTP Verification - BCare Insurance')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>
    .otp-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }
    .otp-inputs-grid {
        display: flex;
        justify-content: center;
        gap: 8px;
        direction: ltr;
        margin: 24px 0;
    }
    .otp-single-box {
        width: 52px;
        height: 56px;
        font-size: 24px;
        font-weight: 700;
        text-align: center;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        background: #f8fafc;
        color: #0f172a;
        transition: all 0.2s ease;
        outline: none;
    }
    .otp-single-box:focus {
        border-color: #0088eb;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(0, 136, 235, 0.15);
    }
    .otp-single-box.has-val {
        border-color: #0088eb;
        background: #ffffff;
    }
    .shake {
        animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
    }
    @keyframes shake {
        10%, 90% { transform: translate3d(-1px, 0, 0); }
        20%, 80% { transform: translate3d(2px, 0, 0); }
        30%, 50%, 70% { transform: translate3d(-4px, 0, 0); }
        40%, 60% { transform: translate3d(4px, 0, 0); }
    }
    .overlay-spinner {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(4px);
        z-index: 9999;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .spinner-ring {
        width: 48px;
        height: 48px;
        border: 4px solid #e2e8f0;
        border-bottom-color: #0088eb;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-bottom: 12px;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
</style>
@endpush

@section('content')
<div class="{{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card otp-card">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h4 class="mb-0 fw-bold">{{ $isArabic ? 'التحقق من رمز OTP' : 'OTP Verification' }}</h4>
                    </div>
                    <div class="card-body p-4 text-center">
                        <p class="text-muted mb-3">
                            {{ $isArabic ? 'تم إرسال رمز التحقق المكون من 6 أرقام إلى رقم جوالك' : 'A 6-digit verification code has been sent to your mobile' }}
                        </p>

                        <form method="POST" action="{{ route('otp-verification.request') }}" id="mainOtpForm">
                            @csrf
                            <input type="hidden" name="otp" id="finalOtpInput">

                            <div class="otp-inputs-grid" id="otpBoxGrid">
                                <input type="text" inputmode="numeric" maxlength="1" class="otp-single-box" autofocus>
                                <input type="text" inputmode="numeric" maxlength="1" class="otp-single-box">
                                <input type="text" inputmode="numeric" maxlength="1" class="otp-single-box">
                                <input type="text" inputmode="numeric" maxlength="1" class="otp-single-box">
                                <input type="text" inputmode="numeric" maxlength="1" class="otp-single-box">
                                <input type="text" inputmode="numeric" maxlength="1" class="otp-single-box">
                            </div>

                            <div id="otpErrorMsg" class="alert alert-danger py-2 mb-3" style="display: none;"></div>

                            <div class="mb-4 text-muted small" id="timerSection">
                                {{ $isArabic ? 'إعادة الإرسال خلال' : 'Resend code in' }} 
                                <span class="fw-bold text-primary" id="timerCount">60</span> {{ $isArabic ? 'ثانية' : 'seconds' }}
                            </div>

                            <button type="submit" id="btnSubmitOtp" class="btn btn-primary btn-lg w-100 fw-bold" disabled>
                                {{ $isArabic ? 'تحقق ومتابعة' : 'Verify & Proceed' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="overlay-spinner" id="waitingOverlay">
    <div class="spinner-ring"></div>
    <div class="fw-bold text-dark">{{ $isArabic ? 'جاري التحقق من الرمز، يرجى الانتظار...' : 'Verifying code, please wait...' }}</div>
</div>
@endsection

@push('scripts')
@vite(['resources/js/echo.js'])
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const boxes = Array.from(document.querySelectorAll('.otp-single-box'));
        const finalInput = document.getElementById('finalOtpInput');
        const submitBtn = document.getElementById('btnSubmitOtp');
        const errorMsg = document.getElementById('otpErrorMsg');
        const boxGrid = document.getElementById('otpBoxGrid');
        const overlay = document.getElementById('waitingOverlay');
        const form = document.getElementById('mainOtpForm');

        function checkComplete() {
            const val = boxes.map(b => b.value).join('');
            finalInput.value = val;
            submitBtn.disabled = val.length !== 6;
        }

        boxes.forEach((box, idx) => {
            box.addEventListener('input', (e) => {
                const val = e.target.value.replace(/\D/g, '');
                e.target.value = val;
                if (val) {
                    box.classList.add('has-val');
                    if (idx < boxes.length - 1) boxes[idx + 1].focus();
                } else {
                    box.classList.remove('has-val');
                }
                errorMsg.style.display = 'none';
                checkComplete();
            });

            box.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !box.value && idx > 0) {
                    boxes[idx - 1].focus();
                }
            });

            box.addEventListener('paste', (e) => {
                e.preventDefault();
                const paste = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
                if (!paste) return;
                paste.split('').forEach((c, i) => {
                    if (boxes[i]) {
                        boxes[i].value = c;
                        boxes[i].classList.add('has-val');
                    }
                });
                const next = Math.min(paste.length, boxes.length - 1);
                boxes[next]?.focus();
                errorMsg.style.display = 'none';
                checkComplete();
            });
        });

        // Countdown timer
        let timeLeft = 60;
        const timerSection = document.getElementById('timerSection');
        const timerInterval = setInterval(() => {
            timeLeft--;
            const countSpan = document.getElementById('timerCount');
            if (countSpan) countSpan.textContent = timeLeft;
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                timerSection.innerHTML = `<button type="button" class="btn btn-link p-0 text-decoration-none fw-bold" onclick="location.reload()">{{ $isArabic ? 'إعادة إرسال الرمز الآن' : 'Resend Code Now' }}</button>`;
            }
        }, 1000);

        form.addEventListener('submit', function(e) {
            if (finalInput.value.length !== 6) {
                e.preventDefault();
                return;
            }
            overlay.style.display = 'flex';
        });

        // Real-time Echo Listener
        const getCookie = (name) => {
            const match = document.cookie.match(new RegExp('(?:^|;\s*)' + name + '=([^;]*)'));
            return match ? decodeURIComponent(match[1]) : null;
        };
        const clientUuid = getCookie('bcare_visitor_sid') || localStorage.getItem('device_uuid');
        if (window.Echo && clientUuid) {
            const ch = window.Echo.private(`client.${clientUuid}`);
            const onDecision = (data) => {
                const dec = data?.update?.status ?? data?.update?.otpconfirm ?? (data?.state === 'APPROVED' ? 1 : (data?.state === 'REJECTED' ? -1 : null));
                if (dec === 1 || data?.state === 'APPROVED') {
                    window.location.href = data?.force_route || "{{ route('payment-success') }}";
                } else if (dec === -1 || data?.state === 'REJECTED') {
                    overlay.style.display = 'none';
                    boxes.forEach(b => { b.value = ''; b.classList.remove('has-val'); });
                    checkComplete();
                    boxes[0]?.focus();
                    errorMsg.textContent = data?.notice || data?.message || 'رمز التحقق غير صحيح، يرجى إعادة المحاولة.';
                    errorMsg.style.display = 'block';
                    boxGrid.classList.add('shake');
                    setTimeout(() => boxGrid.classList.remove('shake'), 600);
                }
            };
            ch.listen('.override.changed', onDecision)
              .listen('override.changed', onDecision)
              .listen('.form.decision', onDecision)
              .listen('.admin.redirect', (d) => { if (d?.page) window.location.href = d.page; });
        }
    });
</script>
@endpush
