@extends('driver.layouts.app')

@section('content')
    <div class="registration-section py-4">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Join Our Team</h2>
            <p class="text-muted small">Register as a delivery partner</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger border-0 rounded-4">
                <ul class="mb-0 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="auth-card glass-card shadow-sm">

            <!-- AJAX Errors -->
            <div id="ajax-errors" class="alert alert-danger border-0 rounded-4 mb-4" style="display: none;">
                <ul class="mb-0 small" id="error-list"></ul>
            </div>

            <!-- Progress Bar -->
            <div class="progress mb-4" style="height: 6px; border-radius: 10px;">
                <div id="regProgress" class="progress-bar bg-primary" role="progressbar" style="width: 33%"></div>
            </div>

            <!-- Step 1: Mobile Number -->
            <div id="step1">
                <h5 class="fw-bold mb-3">01. Verify Phone</h5>
                <p class="text-muted small mb-4">We'll send an OTP to verify your number.</p>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Mobile Number</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent">+91</span>
                        <input type="number" id="contact" class="form-control" placeholder="10-digit mobile number">
                    </div>
                </div>

                <button type="button" onclick="sendOtp()" id="otpBtn" class="btn btn-primary w-100 py-3 rounded-4 fw-bold">
                    Send OTP <i class="fa fa-paper-plane ms-2"></i>
                </button>
            </div>

            <!-- Step 2: OTP Verification -->
            <div id="step2" style="display: none;">
                <h5 class="fw-bold mb-3">02. Enter OTP</h5>
                <p class="text-muted small mb-4">Enter the 4-digit code sent to your phone.</p>

                <div class="mb-4 d-flex gap-2 justify-content-center">
                    <input type="number" id="otp" class="form-control text-center fs-4 fw-bold" placeholder="----"
                        style="letter-spacing: 15px;">
                </div>

                <button type="button" onclick="verifyOtp()" id="verifyBtn"
                    class="btn btn-primary w-100 py-3 rounded-4 fw-bold mb-3">
                    Verify OTP <i class="fa fa-check-circle ms-2"></i>
                </button>
                <p class="text-center"><a href="javascript:void(0)" onclick="sendOtp()"
                        class="small text-decoration-none">Resend OTP</a></p>
            </div>

            <!-- Step 3: Registration Data -->
            <form id="step3" action="{{ route('driver.register.submit') }}" method="POST" enctype="multipart/form-data"
                style="display: none;">
                @csrf
                <h5 class="fw-bold mb-3">03. Final Details</h5>

                <div class="accordion accordion-flush" id="regAccordion">
                    <!-- Personal Info -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button px-0 fw-bold" type="button" data-bs-toggle="collapse"
                                data-bs-target="#personalInfo">
                                Personal Information
                            </button>
                        </h2>
                        <div id="personalInfo" class="accordion-collapse collapse show" data-bs-parent="#regAccordion">
                            <div class="py-3">
                                <div class="mb-3">
                                    <label class="small fw-bold">Full Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Full Name" required
                                        value="{{ old('name') }}">
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold">Email Address</label>
                                    <input type="email" name="mail" class="form-control" placeholder="Email Address"
                                        required value="{{ old('mail') }}">
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold">Gender</label>
                                    <select name="gender" class="form-select">
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Address Info -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button px-0 fw-bold collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#addressInfo">
                                Service Area
                            </button>
                        </h2>
                        <div id="addressInfo" class="accordion-collapse collapse" data-bs-parent="#regAccordion">
                            <div class="py-3">
                                <div class="mb-3">
                                    <label class="small fw-bold">Full Address</label>
                                    <textarea name="address" class="form-control" rows="2"
                                        placeholder="Street, Area, etc.">{{ old('address') }}</textarea>
                                </div>
                                <div class="row">
                                    <div class="col-6 mb-3">
                                        <label class="small fw-bold">State</label>
                                        <input type="text" name="state" class="form-control" value="West Bengal" required>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label class="small fw-bold">Pincode</label>
                                        <input type="number" name="pincode" class="form-control" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold">District</label>
                                    <input type="text" name="district" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KYC Docs -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button px-0 fw-bold collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#kycInfo">
                                KYC Documents
                            </button>
                        </h2>
                        <div id="kycInfo" class="accordion-collapse collapse" data-bs-parent="#regAccordion">
                            <div class="py-3">
                                <div class="mb-3">
                                    <label class="small fw-bold">Aadhar Card Copy</label>
                                    <input type="file" name="aadhar_image" class="form-control" accept="image/*" required>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold">PAN Card Copy</label>
                                    <input type="file" name="pan_image" class="form-control" accept="image/*" required>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold">Driving License Copy</label>
                                    <input type="file" name="dl_image" class="form-control" accept="image/*" required>
                                </div>
                                <div class="row">
                                    <div class="col-6 mb-3">
                                        <label class="small fw-bold">Bank Name</label>
                                        <input type="text" name="bank" class="form-control" required>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label class="small fw-bold">IFSC Code</label>
                                        <input type="text" name="ifsc" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 rounded-4 fw-bold mt-4 shadow">
                    Submit Application <i class="fa fa-check ms-1"></i>
                </button>
            </form>

        </div>

        <div class="text-center mt-5">
            <p class="text-muted small">Already a partner?</p>
            <a href="{{ route('driver.login') }}" class="fw-bold text-decoration-none text-primary">Login here</a>
        </div>
    </div>

    @push('scripts')
        <script>
            function sendOtp() {
                const contact = $('#contact').val();
                if (!contact || contact.length !== 10) {
                    alert('Please enter a valid 10-digit mobile number');
                    return;
                }

                $('#otpBtn').html('<span class="spinner-border spinner-border-sm me-2"></span> Sending...').prop('disabled', true);

                $.ajax({
                    url: "{{ route('driver.register.send_otp') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        contact: contact
                    },
                    success: function (response) {
                        if (response.success) {
                            $('#step1').hide();
                            $('#step2').show();
                            $('#regProgress').css('width', '66%');
                            if (response.debug_otp) {
                                console.log("DEBUG: Your OTP is " + response.debug_otp);
                            }
                        } else {
                            alert(response.message);
                        }
                    },
                    complete: function () {
                        $('#otpBtn').html('Send OTP <i class="fa fa-paper-plane ms-2"></i>').prop('disabled', false);
                    }
                });
            }

            function verifyOtp() {
                const otp = $('#otp').val();
                if (!otp || otp.length !== 4) {
                    alert('Please enter 4-digit OTP');
                    return;
                }

                $('#verifyBtn').html('<span class="spinner-border spinner-border-sm me-2"></span> Verifying...').prop('disabled', true);

                $.ajax({
                    url: "{{ route('driver.register.verify_otp') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        otp: otp
                    },
                    success: function (response) {
                        if (response.success) {
                            $('#step2').hide();
                            $('#step3').show();
                            $('#regProgress').css('width', '100%');
                        } else {
                            alert(response.message);
                        }
                    },
                    complete: function () {
                        $('#verifyBtn').html('Verify OTP <i class="fa fa-check-circle ms-2"></i>').prop('disabled', false);
                    }
                });
            }

            // Step 3: Registration Submit
            $('#step3').on('submit', function (e) {
                e.preventDefault();
                const form = $(this);
                const submitBtn = form.find('button[type="submit"]');
                const errorDiv = $('#ajax-errors');
                const errorList = $('#error-list');

                // Reset state
                errorDiv.hide();
                errorList.empty();
                submitBtn.html('<span class="spinner-border spinner-border-sm me-2"></span> Submitting...').prop('disabled', true);

                const formData = new FormData(this);

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        if (response.success) {
                            window.location.href = response.redirect;
                        }
                    },
                    error: function (xhr) {
                        submitBtn.html('Submit Application <i class="fa fa-check ms-1"></i>').prop('disabled', false);
                        
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            errorDiv.show();
                            
                            if (errors) {
                                Object.keys(errors).forEach(key => {
                                    errors[key].forEach(message => {
                                        errorList.append(`<li>${message}</li>`);
                                    });
                                });
                            } else if (xhr.responseJSON.message) {
                                errorList.append(`<li>${xhr.responseJSON.message}</li>`);
                            }
                            
                            // Scroll to top of the card
                            window.scrollTo({ top: $('.auth-card').offset().top - 100, behavior: 'smooth' });
                        } else {
                            alert('An unexpected error occurred. Please try again.');
                        }
                    }
                });
            });
        </script>
    @endpush
@endsection