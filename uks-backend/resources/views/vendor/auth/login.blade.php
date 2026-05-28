<!-- filepath: d:\xamp\htdocs\uksbazar_new_27_03_2026\resources\views\vendor\auth\login.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UKS BAZAR Vendor | Login</title>
    <link rel="shortcut icon" href="assets/img/logo/favicon.png" type="image/x-icon">
    <link id="bootstrap-css" rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/conca.css') }}">
</head>
<body>
    <div class="auth-wrapper auth-cover min-vh-100 d-flex align-items-center justify-content-center">
        <div class="col-xl-9 col-lg-7 col-md-9 col-11">
            <div class="row position-relative z-2 mx-0 shadow-xl rounded overflow-hidden card-bg">
                <div class="col-xxl-6 col-xl-5 col-lg-12 d-xl-block d-none px-0">
                    <div class="auth-cover-wrapper h-100 d-flex align-items-center">
                        <div class="auth-cover-content">
                            <h4 class="text-white fs-10 fw-bold">Welcome To <br> UKS BAZAR Vendor Portal.</h4>
                            <p class="">Grow your business with us. <br> Manage your store efficiently.</p>

                            <div class="auth-cover-image pt-12">
                                <img src="{{ asset('assets/image/auth-login-cover.png') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-6 col-xl-7">
                    <div class="row justify-content-center align-items-center h-100">
                        <div class="col-sm-10 col-12">
                            <div class="py-12 px-5">
                                <div class="mb-7">
                                    <div class="d-flex align-items-center justify-content-center mb-5">
                                        <img class="app-main-logo logo-black" width="120" src="{{ asset('assets/image/logo.png') }}" alt="UKS Bazar">
                                        <img class="app-main-logo logo-white d-none" width="120" src="{{ asset('assets/image/logo.png') }}" alt="UKS Bazar">
                                    </div>
                                    <div class="text-center">
                                        <h4 class="mb-1 fw-semibold">Vendor Login</h4>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('vendor.login.submit') }}">
                                    @csrf
                                    <div class="divider">
                                        <div class="divider-text">Sign in with Email</div>
                                    </div>

                                    <!-- Email Field -->
                                    <div class="mb-3">
                                        <label for="loginEmail" class="form-label">Email</label>
                                        <input
                                            type="email"
                                            name="mail"
                                            class="form-control @error('mail') is-invalid @enderror"
                                            id="loginEmail"
                                            placeholder="vendor@example.com"
                                            value="{{ old('mail') }}"
                                        >
                                        @error('mail')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <!-- Password Field -->
                                    <div class="mb-3">
                                        <label for="loginPassword" class="form-label">Password</label>
                                        <div class="input-group">
                                            <input
                                                type="password"
                                                name="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                placeholder="**********"
                                                id="loginPassword"
                                            >
                                            <span class="input-group-text password-toggle">
                                                <span class="close-eye password-eye">
                                                    <svg width="22" height="10" viewBox="0 0 22 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M21 1C21 1 17 7 11 7C5 7 1 1 1 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                                        <path d="M14 6.5L15.5 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M19 4L21 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M1 6L3 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M8 6.5L6.5 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </span>
                                                <span class="open-eye password-eye d-none">
                                                    <svg width="22" height="16" viewBox="0 0 22 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M20.544 7.04498C20.848 7.4713 21 7.68447 21 8C21 8.31553 20.848 8.52869 20.544 8.95501C19.1779 10.8706 15.6892 15 11 15C6.31078 15 2.8221 10.8706 1.45604 8.95502C1.15201 8.5287 1 8.31553 1 8C1 7.68447 1.15201 7.47131 1.45604 7.04499C2.8221 5.12944 6.31078 1 11 1C15.6892 1 19.1779 5.12944 20.544 7.04498Z" stroke="currentColor" stroke-width="1.5" />
                                                        <path d="M14 8C14 6.34315 12.6569 5 11 5C9.34315 5 8 6.34315 8 8C8 9.65685 9.34315 11 11 11C12.6569 11 14 9.65685 14 8Z" stroke="currentColor" stroke-width="1.5" />
                                                    </svg>
                                                </span>
                                            </span>
                                            @error('password')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-5">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="remember" id="loginAccept" {{ old('remember') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="loginAccept">Remember me</label>
                                            </div>
                                            <p class="m-0">
                                                <a href="javascript:void(0)" class="text-hover-underline">Lost Password?</a>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-primary w-100">Login</button>
                                        </div>
                                    </div>

                                    <div class="divider">
                                        <div class="divider-text">Don't have an account?</div>
                                    </div>

                                    <div class="mb-3 mt-4">
                                        <div class="text-center">
                                            <a href="{{ route('vendor.register') }}" class="btn btn-outline-primary w-100">
                                                Become a Partner (Register)
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <script src="{{ asset('assets/js/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/js/conca-sidebar.js') }}"></script>
    <script src="{{ asset('assets/js/conca.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            @if(session('unapproved'))
                Swal.fire({
                    icon: 'warning',
                    title: 'Account Pending Approval',
                    text: "{{ session('unapproved') }}",
                    confirmButtonColor: '#3E10BE',
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp'
                    }
                });
            @endif

            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Registration Successful',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#3E10BE'
                });
            @endif
        });

        // Password Toggle logic
        $(document).on('click', '.password-toggle', function() {
            const input = $('#loginPassword');
            const type = input.attr('type') === 'password' ? 'text' : 'password';
            input.attr('type', type);
            $('.password-eye').toggleClass('d-none');
        });
    </script>
</body>
</html>
