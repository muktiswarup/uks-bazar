@extends('driver.layouts.app')

@section('content')
<div class="auth-section py-5">
    <div class="text-center mb-5">
        <img src="{{ url('storage-file/assets/image/logo.png') }}" height="60" alt="Logo" class="mb-3">
        <h2 class="fw-bold">Driver Login</h2>
        <p class="text-muted">Enter your registered mobile number to receive an OTP.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 rounded-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('unapproved'))
        <div class="alert alert-warning border-0 rounded-4">
            {{ session('unapproved') }}
        </div>
    @endif

    <div class="auth-card glass-card">

        {{-- AJAX message box --}}
        <div id="otp-message" class="alert border-0 rounded-4 mb-3" style="display: none;"></div>

        {{-- Step 1: Enter Mobile --}}
        <div id="loginStep1">
            <h5 class="fw-bold mb-3">Step 1 — Enter Mobile Number</h5>
            <p class="text-muted small mb-4">We'll send a one-time password to your registered number.</p>

            <div class="mb-4">
                <label class="form-label fw-semibold">Mobile Number</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0">+91</span>
                    <input type="number" id="loginContact" class="form-control border-start-0 ps-0"
                        placeholder="10-digit mobile number" maxlength="10">
                </div>
            </div>

            <button type="button" onclick="sendLoginOtp()" id="sendOtpBtn"
                class="btn btn-primary w-100 py-3 rounded-4 fw-bold shadow-sm">
                Send OTP <i class="fa fa-paper-plane ms-2"></i>
            </button>
        </div>

        {{-- Step 2: Enter OTP --}}
        <div id="loginStep2" style="display: none;">
            <h5 class="fw-bold mb-3">Step 2 — Enter OTP</h5>
            <p class="text-muted small mb-4">Enter the 4-digit code sent to your mobile.</p>

            <div class="mb-4 d-flex gap-2 justify-content-center">
                <input type="number" id="loginOtp" class="form-control text-center fs-4 fw-bold"
                    placeholder="----" style="letter-spacing: 15px; max-width: 200px;">
            </div>

            <button type="button" onclick="verifyLoginOtp()" id="verifyLoginOtpBtn"
                class="btn btn-primary w-100 py-3 rounded-4 fw-bold mb-3">
                Verify & Login <i class="fa fa-sign-in ms-2"></i>
            </button>

            <p class="text-center small">
                Didn't receive?
                <a href="javascript:void(0)" onclick="resendLoginOtp()" class="text-primary fw-semibold text-decoration-none">Resend OTP</a>
            </p>
        </div>

        <div class="text-center mt-5">
            <p class="text-muted small">Don't have an account?</p>
            <a href="{{ route('driver.register') }}" class="btn btn-outline-dark btn-sm rounded-pill px-4">
                Become a Driver
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function showMessage(type, text) {
        const box = $('#otp-message');
        box.removeClass('alert-success alert-danger alert-warning')
           .addClass('alert-' + type)
           .text(text)
           .show();
    }

    function sendLoginOtp() {
        const contact = $('#loginContact').val().trim();
        if (!contact || contact.length !== 10) {
            showMessage('danger', 'Please enter a valid 10-digit mobile number.');
            return;
        }

        const btn = $('#sendOtpBtn');
        btn.html('<span class="spinner-border spinner-border-sm me-2"></span> Sending...').prop('disabled', true);
        $('#otp-message').hide();

        $.ajax({
            url: "{{ route('driver.login.send_otp') }}",
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                contact: contact
            },
            success: function (res) {
                if (res.success) {
                    $('#loginStep1').hide();
                    $('#loginStep2').show();
                    showMessage('success', res.message);
                } else {
                    showMessage('danger', res.message);
                    btn.html('Send OTP <i class="fa fa-paper-plane ms-2"></i>').prop('disabled', false);
                }
            },
            error: function () {
                showMessage('danger', 'Something went wrong. Please try again.');
                btn.html('Send OTP <i class="fa fa-paper-plane ms-2"></i>').prop('disabled', false);
            }
        });
    }

    function verifyLoginOtp() {
        const otp = $('#loginOtp').val().trim();
        if (!otp || otp.length !== 4) {
            showMessage('danger', 'Please enter the 4-digit OTP.');
            return;
        }

        const btn = $('#verifyLoginOtpBtn');
        btn.html('<span class="spinner-border spinner-border-sm me-2"></span> Verifying...').prop('disabled', true);

        $.ajax({
            url: "{{ route('driver.login.verify_otp') }}",
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                otp: otp
            },
            success: function (res) {
                if (res.success) {
                    showMessage('success', 'Login successful! Redirecting...');
                    setTimeout(function () {
                        window.location.href = res.redirect;
                    }, 800);
                } else {
                    showMessage('danger', res.message);
                    btn.html('Verify & Login <i class="fa fa-sign-in ms-2"></i>').prop('disabled', false);
                }
            },
            error: function () {
                showMessage('danger', 'Something went wrong. Please try again.');
                btn.html('Verify & Login <i class="fa fa-sign-in ms-2"></i>').prop('disabled', false);
            }
        });
    }

    function resendLoginOtp() {
        $('#loginStep2').hide();
        $('#loginStep1').show();
        $('#loginOtp').val('');
        $('#otp-message').hide();
        $('#sendOtpBtn').html('Send OTP <i class="fa fa-paper-plane ms-2"></i>').prop('disabled', false);
    }
</script>
@endpush
@endsection
