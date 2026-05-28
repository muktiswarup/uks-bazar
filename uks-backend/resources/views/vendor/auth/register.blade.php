<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UKS BAZAR Vendor | Register</title>
    <link rel="shortcut icon" href="{{ asset('assets/image/logo.png') }}" type="image/x-icon">
    <link id="bootstrap-css" rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/conca.css') }}">
    <!-- Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAP_API') }}&libraries=places"></script>
    <style>
        :root {
            --primary: #3E10BE;
            --secondary: #6c757d;
            --accent: #FFD700;
        }
        body {
            background-color: #f8f9fa;
            font-family: 'Inter', sans-serif;
        }
        .register-container {
            min-vh-100;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .auth-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 100%;
            max-width: 90vw;
            min-height: 550px;
        }
        .auth-side {
            background: linear-gradient(135deg, var(--primary), #5a27e0);
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .step-content {
            display: none;
            padding: 40px;
            animation: fadeIn 0.5s ease;
        }
        .step-content.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .option-card {
            border: 2px solid #eee;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .option-card:hover, .option-card.active {
            border-color: var(--primary);
            background: rgba(62, 16, 190, 0.05);
            transform: translateY(-3px);
        }
        .option-card .icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 15px;
        }
        .btn-start {
            background: var(--accent);
            color: #000;
            font-weight: bold;
            padding: 12px 30px;
            border-radius: 30px;
            border: none;
            transition: 0.3s;
        }
        .btn-start:hover {
            transform: scale(1.05);
            background: #e6c200;
        }
        .progress-bar-custom {
            height: 6px;
            background: #eee;
            border-radius: 3px;
            margin-bottom: 30px;
            position: relative;
        }
        .progress-fill {
            height: 100%;
            background: var(--primary);
            border-radius: 3px;
            width: 0%;
            transition: width 0.4s ease;
        }
        .otp-input {
            border: 2px solid #ddd !important;
            color: #333 !important;
            background-color: #fff !important;
        }
        .otp-input:focus {
            border-color: var(--primary) !important;
            box-shadow: none !important;
        }
        #map {
            height: 300px;
            width: 100%;
            border-radius: 12px;
            border: 2px solid #ddd;
            display: none;
            margin-top: 15px;
        }
        .map-status-badge {
            display: none;
            font-size: 0.75rem;
            padding: 4px 10px;
            border-radius: 20px;
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <div class="register-container mt-12 mb-12">
        <div class="auth-card">
            <div class="row g-0 h-100">
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="auth-side h-100 text-center">
                        <img src="{{ asset('assets/image/logo.png') }}" width="120" class="mb-5 mx-auto bg-white p-2 rounded">
                        <h2 class="fw-bold mb-4">Partner with UKS BAZAR</h2>
                        <p class="mb-5 opacity-75">Start your digital journey today. Reach thousands of customers and grow your business daily.</p>
                        <div class="mt-auto">
                            <img src="{{ asset('assets/image/auth-login-cover.png') }}" class="img-fluid rounded" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="h-100">
                        <form id="registerForm" action="{{ route('vendor.register.submit') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <!-- Step 0: Welcome -->
                            <div class="step-content text-center active" id="step0">
                                <div class="py-12">
                                    <h1 class="display-5 fw-bold text-dark mb-4">Start Selling!</h1>
                                    <p class="text-muted mb-7 fs-5">Join the fastest growing marketplace in Odisha. Sell groceries or serve food from your restaurant.</p>
                                    <button type="button" class="btn btn-start btn-lg" onclick="nextStep(1)">
                                        Register My Business <i class="fa fa-arrow-right ms-2"></i>
                                    </button>
                                    <div class="mt-7">
                                        <p>Already have an account? <a href="{{ route('vendor.login') }}" class="text-primary fw-bold text-decoration-none">Login Here</a></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Step 1: Category Selection -->
                            <div class="step-content" id="step1">
                                <h3 class="fw-bold mb-2 text-dark text-center">Select Business Type</h3>
                                <p class="text-muted text-center mb-7">Help us categorize your store correctly.</p>
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <div class="option-card" onclick="selectCategory('Restaurant', this)">
                                            <div class="icon"><i class="fa fa-utensils"></i></div>
                                            <h5 class="fw-bold">Restaurant</h5>
                                            <p class="small text-muted mb-0">Serve freshly cooked food to customers.</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="option-card" onclick="selectCategory('Grocery', this)">
                                            <div class="icon"><i class="fa fa-shopping-basket"></i></div>
                                            <h5 class="fw-bold">Product (Grocery)</h5>
                                            <p class="small text-muted mb-0">Sell general items, daily needs & groceries.</p>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="category" id="selected_category" value="{{ session('registration_category') }}">
                                <div class="mt-7 d-flex justify-content-between">
                                    <button type="button" class="btn btn-link text-muted" onclick="prevStep(0)">Back</button>
                                    <button type="button" class="btn btn-primary px-7" id="btnStep1" disabled onclick="nextStep(2)">Continue</button>
                                </div>
                            </div>

                            <!-- Step 2: Mobile Entry -->
                            <div class="step-content" id="step2">
                                <h3 class="fw-bold mb-2 text-dark text-center">Mobile Verification</h3>
                                <p class="text-muted text-center mb-7">Enter your 10-digit mobile number to receive an OTP.</p>
                                <div class="mb-4">
                                    <label class="form-label">Phone Number</label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-white">+91</span>
                                        <input type="number" id="contact" name="contact" class="form-control" placeholder="98XXXXXXXX" pattern="[0-9]{10}" value="{{ session('registration_contact') }}">
                                    </div>
                                    <div id="contactError" class="text-danger small mt-1"></div>
                                </div>
                                <div class="mt-7 d-flex justify-content-between">
                                    <button type="button" class="btn btn-link text-muted" onclick="prevStep(1)">Back</button>
                                    <button type="button" class="btn btn-primary px-7" id="btnSendOtp" onclick="sendOtp()">Send OTP <i class="fa fa-paper-plane ms-2"></i></button>
                                </div>
                            </div>

                            <!-- Step 3: OTP Verification -->
                            <div class="step-content" id="step3">
                                <h3 class="fw-bold mb-2 text-dark text-center">Verify OTP</h3>
                                <p class="text-muted text-center mb-7">We've sent a 4-digit code to <span class="fw-bold text-dark" id="display_contact"></span></p>
                                <div class="mb-4 text-center">
                                    <div class="d-flex justify-content-center gap-2 mb-4">
                                        <input type="text" inputmode="numeric" class="form-control text-center fs-4 fw-bold otp-input" maxlength="1" style="width: 64px; height: 60px;">
                                        <input type="text" inputmode="numeric" class="form-control text-center fs-4 fw-bold otp-input" maxlength="1" style="width: 64px; height: 60px;">
                                        <input type="text" inputmode="numeric" class="form-control text-center fs-4 fw-bold otp-input" maxlength="1" style="width: 64px; height: 60px;">
                                        <input type="text" inputmode="numeric" class="form-control text-center fs-4 fw-bold otp-input" maxlength="1" style="width: 64px; height: 60px;">
                                    </div>
                                    <input type="hidden" name="otp" id="final_otp">
                                    <div id="otpError" class="text-danger small"></div>
                                    <p class="mt-4 text-muted">Didn't receive? <a href="javascript:void(0)" class="text-primary text-decoration-none" onclick="sendOtp()">Resend OTP</a></p>
                                </div>
                                <div class="mt-7 d-flex justify-content-between">
                                    <button type="button" class="btn btn-link text-muted" onclick="prevStep(2)">Change Number</button>
                                    <button type="button" class="btn btn-primary px-7" id="btnVerifyOtp" onclick="verifyOtp()">Verify & Continue</button>
                                </div>
                            </div>

                            <!-- Step 4: Personal & Location Details -->
                            <div class="step-content" id="step4">
                                <h3 class="fw-bold mb-2 text-dark">Business Profile</h3>
                                <p class="text-muted mb-5">Personal and location details for your business.</p>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Owner Name</label>
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Full Name" value="{{ old('name') }}" required>
                                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Shop/Store Name</label>
                                        <input type="text" name="shop" class="form-control @error('shop') is-invalid @enderror" placeholder="Business Name" value="{{ old('shop') }}" required>
                                        @error('shop') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email Address</label>
                                        <input type="email" name="mail" class="form-control @error('mail') is-invalid @enderror" placeholder="email@example.com" value="{{ old('mail') }}" required>
                                        @error('mail') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Gender</label>
                                        <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                                            <option value="" disabled selected>Select Gender</option>
                                            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                            <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label class="form-label mb-0">Full Office/Shop Address</label>
                                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="geocodeAddress()">
                                                <i class="fa fa-location-dot me-1"></i> Verify on Map
                                            </button>
                                        </div>
                                        <textarea name="address" id="address_field" class="form-control @error('address') is-invalid @enderror" rows="2" placeholder="Street, Landmark, etc." required>{{ old('address') }}</textarea>
                                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        
                                        <div id="map"></div>
                                        <div id="map-status" class="map-status-badge"></div>
                                        <p class="small text-muted mt-2 mb-0" id="map-hint" style="display: none;">
                                            <i class="fa fa-info-circle me-1"></i> You can drag the marker to your exact shop location.
                                        </p>

                                        <input type="hidden" name="latitude" id="lat_field" value="{{ old('latitude') }}">
                                        <input type="hidden" name="longitude" id="lng_field" value="{{ old('longitude') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">State</label>
                                        <input type="text" name="state" class="form-control @error('state') is-invalid @enderror" placeholder="e.g. Odisha" value="{{ old('state', 'Odisha') }}" required>
                                        @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">District</label>
                                        <input type="text" name="district" class="form-control @error('district') is-invalid @enderror" placeholder="e.g. Khordha" value="{{ old('district') }}" required>
                                        @error('district') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Pincode</label>
                                        <input type="text" name="pincode" class="form-control @error('pincode') is-invalid @enderror" placeholder="6 Digits" maxlength="6" value="{{ old('pincode') }}" required>
                                        @error('pincode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Password</label>
                                        <div class="input-group">
                                            <input type="password" name="password" id="regPassword" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 6 chars" required>
                                            <button class="input-group-text toggle-password" type="button" data-target="regPassword">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Confirm Password</label>
                                        <div class="input-group">
                                            <input type="password" name="password_confirmation" id="regConfirmPassword" class="form-control" placeholder="Verify password" required>
                                            <button class="input-group-text toggle-password" type="button" data-target="regConfirmPassword">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-7 d-flex justify-content-between">
                                    <button type="button" class="btn btn-link text-muted" onclick="prevStep(3)">Back</button>
                                    <button type="button" class="btn btn-primary px-7" onclick="nextStep(5)">Continue <i class="fa fa-arrow-right ms-2"></i></button>
                                </div>
                            </div>

                            <!-- Step 5: Banking & Documents -->
                            <div class="step-content" id="step5">
                                <h3 class="fw-bold mb-2 text-dark">Banking & Documents</h3>
                                <p class="text-muted mb-5">Financial details and business verification documents.</p>
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label">GST Number <span class="text-danger">*</span></label>
                                        <input type="text" name="gst" class="form-control @error('gst') is-invalid @enderror" placeholder="22AAAAA0000A1Z5" value="{{ old('gst') }}" required>
                                        @error('gst') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Bank Name <span class="text-danger">*</span></label>
                                        <input type="text" name="bank" class="form-control @error('bank') is-invalid @enderror" placeholder="e.g. SBI, HDFC" value="{{ old('bank') }}" required>
                                        @error('bank') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">IFSC Code <span class="text-danger">*</span></label>
                                        <input type="text" name="ifsc" class="form-control @error('ifsc') is-invalid @enderror" placeholder="SBIN000XXXX" value="{{ old('ifsc') }}" required>
                                        @error('ifsc') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label">Aadhar Card Image <span class="text-danger">*</span></label>
                                        <input type="file" name="aadhar_image" class="form-control @error('aadhar_image') is-invalid @enderror" accept="image/*" required>
                                        @error('aadhar_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        <div class="small text-muted mt-1">Upload front side clearly</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">PAN Card Image <span class="text-danger">*</span></label>
                                        <input type="file" name="pan_image" class="form-control @error('pan_image') is-invalid @enderror" accept="image/*" required>
                                        @error('pan_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Trade License <span class="text-danger">*</span></label>
                                        <input type="file" name="license_image" class="form-control @error('license_image') is-invalid @enderror" accept="image/*" required>
                                        @error('license_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">GST Document <span class="text-danger">*</span></label>
                                        <input type="file" name="gst_doc" class="form-control @error('gst_doc') is-invalid @enderror" accept="image/*" required>
                                        @error('gst_doc') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="mt-4 p-3 bg-light rounded border">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="termsAgree" required>
                                        <label class="form-check-label small" for="termsAgree">
                                            I hereby declare that the information provided is true and correct to the best of my knowledge. I agree to the <a href="#" class="text-primary">Terms & Conditions</a>.
                                        </label>
                                    </div>
                                </div>

                                <div class="mt-7 d-flex justify-content-between">
                                    <button type="button" class="btn btn-link text-muted" onclick="prevStep(4)">Back</button>
                                    <button type="submit" class="btn btn-primary px-7">Complete Registration</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal Overlay (Optional) -->
    <div id="loading" style="display:none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center; flex-direction: column; color: white;">
        <div class="spinner-border mb-3" role="status"></div>
        <span>Processing...</span>
    </div>

    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Leaflet Map JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    
    <script>
        let currentStep = 0;

        @if ($errors->any() || session('error'))
            $(document).ready(function() {
                @php
                    $step5Fields = ['gst', 'bank', 'ifsc', 'aadhar_image', 'pan_image', 'license_image', 'gst_doc'];
                    $hasStep5Error = false;
                    foreach($step5Fields as $field) {
                        if($errors->has($field)) {
                            $hasStep5Error = true;
                            break;
                        }
                    }
                @endphp

                @if($hasStep5Error)
                    nextStep(5);
                @else
                    nextStep(4);
                @endif

                @if(session('error'))
                    Swal.fire({
                        icon: 'error',
                        title: 'Wait!',
                        text: "{{ session('error') }}",
                        confirmButtonColor: '#3E10BE'
                    });
                @else
                    Swal.fire({
                        icon: 'error',
                        title: 'Registration Failed',
                        text: 'Please check the highlighted fields and try again. Note: Passwords must be re-entered for security.',
                        confirmButtonColor: '#3E10BE'
                    });
                @endif
            });
        @elseif(session('otp_verified'))
            $(document).ready(function() {
                nextStep(4);
            });
        @endif

        function nextStep(step) {
            // Validation for Step 4 (Location)
            if (currentStep === 4 && step === 5) {
                const lat = $('#lat_field').val();
                const lng = $('#lng_field').val();
                
                if (!lat || !lng || lat === "" || lng === "") {
                    Swal.fire({
                        icon: 'error',
                        title: 'Location Required',
                        text: 'Please verify your address on the map to continue. Write perfect address to get location.',
                        confirmButtonColor: '#3E10BE'
                    });
                    return;
                }
            }

            $(`#step${currentStep}`).removeClass('active');
            $(`#step${step}`).addClass('active');
            currentStep = step;
        }

        function prevStep(step) {
            $(`#step${currentStep}`).removeClass('active');
            $(`#step${step}`).addClass('active');
            currentStep = step;
        }

        function selectCategory(cat, el) {
            $('.option-card').removeClass('active');
            $(el).addClass('active');
            $('#selected_category').val(cat);
            $('#btnStep1').prop('disabled', false);
        }

        function sendOtp() {
            const contact = $('#contact').val();
            const category = $('#selected_category').val();

            if (!contact || contact.length !== 10) {
                $('#contactError').text('Please enter a valid 10-digit mobile number.');
                return;
            }

            $('#contactError').text('');
            $('#loading').css('display', 'flex');

            $.post("{{ route('vendor.register.send_otp') }}", {
                _token: "{{ csrf_token() }}",
                contact: contact,
                category: category
            }, function(res) {
                $('#loading').hide();
                if (res.success) {
                    $('#display_contact').text('+91 ' + contact);
                    nextStep(3);
                    
                    // Show debug OTP if exists
                    if (res.debug_otp) {
                        Swal.fire({
                            title: 'Debug OTP',
                            text: 'Your test OTP is: ' + res.debug_otp,
                            icon: 'info',
                            timer: 5000
                        });
                    }
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            });
        }

        function verifyOtp() {
            let otp = '';
            $('.otp-input').each(function() {
                otp += $(this).val();
            });

            if (otp.length !== 4) {
                $('#otpError').text('Please enter the 4-digit code.');
                return;
            }

            $('#otpError').text('');
            $('#loading').css('display', 'flex');

            $.post("{{ route('vendor.register.verify_otp') }}", {
                _token: "{{ csrf_token() }}",
                otp: otp
            }, function(res) {
                $('#loading').hide();
                if (res.success) {
                    $('#final_otp').val(otp);
                    nextStep(4);
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            });
        }

        // OTP input auto-focus
        $('.otp-input').on('keyup', function(e) {
            const input = $(this);
            if (input.val().length == 1) {
                input.next().focus();
            }
            if (e.key === 'Backspace') {
                input.prev().focus();
            }
        });

        // Trigger input to allow only numbers
        $('.otp-input').on('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // Toggle Password Visibility
        $(document).on('click', '.toggle-password', function() {
            const targetId = $(this).data('target');
            const targetInput = $(`#${targetId}`);
            const type = targetInput.attr('type') === 'password' ? 'text' : 'password';
            targetInput.attr('type', type);
            $(this).find('i').toggleClass('fa-eye fa-eye-slash');
        });

        // Map & Geocoding Logic
        let map, marker, geocoder;
        
        function initMap(lat = 20.2961, lng = 85.8245) { // Default to Bhubaneswar
            if (map) return;
            
            $('#map').show();
            $('#map-hint').show();
            
            const position = { lat: parseFloat(lat), lng: parseFloat(lng) };
            
            map = new google.maps.Map(document.getElementById("map"), {
                zoom: 13,
                center: position,
                mapTypeControl: false,
                fullscreenControl: false,
                streetViewControl: false
            });

            marker = new google.maps.Marker({
                position: position,
                map: map,
                draggable: true,
                animation: google.maps.Animation.DROP
            });

            geocoder = new google.maps.Geocoder();

            // Drag event
            marker.addListener("dragend", () => {
                const pos = marker.getPosition();
                updateCoords(pos.lat(), pos.lng());
            });
            
            updateCoords(lat, lng);
        }

        function updateCoords(lat, lng) {
            $('#lat_field').val(parseFloat(lat).toFixed(8));
            $('#lng_field').val(parseFloat(lng).toFixed(8));
            
            $('#map-status').text(`Coordinates: ${parseFloat(lat).toFixed(4)}, ${parseFloat(lng).toFixed(4)}`)
                .show().removeClass('bg-danger-subtle text-danger').addClass('bg-success-subtle text-success');
        }

        function geocodeAddress() {
            const address = $('#address_field').val();
            const district = $('input[name="district"]').val();
            const state = $('input[name="state"]').val();
            const pincode = $('input[name="pincode"]').val();

            if (!address || !district || !state || !pincode) {
                Swal.fire('Note', 'Please fill in address, district, state, and pincode to locate your shop accurately.', 'info');
                return;
            }

            let searchAddress = address.replace(/\r?\n|\r/g, " ").replace(/\s+/g, " ").trim();
            const query = `${searchAddress}, ${district}, ${state} ${pincode}, India`;

            $('#loading').css('display', 'flex');

            if (!geocoder) geocoder = new google.maps.Geocoder();

            geocoder.geocode({ address: query, componentRestrictions: { country: 'IN' } }, (results, status) => {
                if (status === "OK") {
                    $('#loading').hide();
                    const loc = results[0].geometry.location;
                    placeMarker(loc.lat(), loc.lng(), 17);
                } else {
                    // Fallback to Pincode + District
                    const fallbackQuery = `${district}, ${state} ${pincode}, India`;
                    geocoder.geocode({ address: fallbackQuery }, (results2, status2) => {
                        $('#loading').hide();
                        if (status2 === "OK") {
                            const loc2 = results2[0].geometry.location;
                            if (!map) initMap(loc2.lat(), loc2.lng());
                            else {
                                map.setCenter(loc2);
                                map.setZoom(14);
                                marker.setPosition(loc2);
                            }

                            // Don't save coords — force user to drag marker
                            $('#lat_field').val('');
                            $('#lng_field').val('');
                            $('#map-status').text('Exact building not found. Showing area center. Please drag marker to your shop.')
                                .show()
                                .removeClass('bg-success-subtle text-success bg-danger-subtle text-danger')
                                .addClass('bg-warning-subtle text-warning');

                            Swal.fire({
                                icon: 'warning',
                                title: 'Building Not Found',
                                text: 'We found your pincode area, but not the exact address. Please drag the marker to your shop location manually.',
                                confirmButtonColor: '#3E10BE'
                            });
                        } else {
                            $('#lat_field').val('');
                            $('#lng_field').val('');
                            $('#map-status').text('Location not found. Please write the address correctly.')
                                .show()
                                .removeClass('bg-success-subtle text-success bg-warning-subtle text-warning')
                                .addClass('bg-danger-subtle text-danger');

                            Swal.fire({
                                icon: 'error',
                                title: 'Invalid Address',
                                text: "We couldn't find this location. Please write a complete address with correct district and pincode.",
                                confirmButtonColor: '#3E10BE'
                            });
                        }
                    });
                }
            });
        }

        function placeMarker(lat, lng, zoom) {
            const pos = { lat: parseFloat(lat), lng: parseFloat(lng) };
            if (!map) initMap(lat, lng);
            else {
                map.setCenter(pos);
                map.setZoom(zoom);
                marker.setPosition(pos);
                updateCoords(lat, lng);
            }
            updateCoords(lat, lng);
        }
    </script>
</body>
</html>
