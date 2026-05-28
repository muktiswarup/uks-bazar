@extends('vendor.layouts.app')

@section('content')
<style>
    .security-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    .security-card .card-header {
        background: linear-gradient(45deg, #3E10BE, #5a27e0);
        color: white;
        padding: 25px;
        border: none;
    }
    .security-card .card-body {
        padding: 40px;
    }
    .form-label {
        font-weight: 600;
        color: #444;
        margin-bottom: 8px;
    }
    .input-group-text {
        background-color: #f8f9fa;
        cursor: pointer;
        border-right: 1px solid #dee2e6;
    }
    .btn-update {
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 8px;
        transition: 0.3s;
    }
    .password-hints {
        background-color: #f0f7ff;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 25px;
    }
    .password-hints ul {
        margin: 0;
        padding-left: 20px;
        font-size: 0.85rem;
        color: #555;
    }
</style>

<div class="app-content-wrapper py-10 pb-13">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('vendor.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item active">Account Security</li>
                    </ol>
                </nav>

                <div class="card security-card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-shield-alt me-2"></i> Update Password</h4>
                        <p class="mb-0 opacity-75 small">Ensure your account stays secure with a strong password.</p>
                    </div>

                    <div class="card-body">
                        {{-- Alert Messages --}}
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-alert="alert"></button>
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-alert="alert"></button>
                            </div>
                        @endif

                        <div class="password-hints">
                            <h6 class="fw-bold mb-2 small text-primary">Password Requirements:</h6>
                            <ul>
                                <li>Minimum 8 characters long</li>
                                <li>Include at least one letter and one number</li>
                                <li>Avoid using common words or your store name</li>
                            </ul>
                        </div>

                        <form action="{{ route('vendor.update-password') }}" method="POST">
                            @csrf
                            
                            {{-- Current Password --}}
                            <div class="mb-4">
                                <label class="form-label">Current Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" placeholder="••••••••">
                                    <button class="input-group-text toggle-password" type="button" data-target="current_password">
                                        <i class="fas fa-eye text-muted"></i>
                                    </button>
                                </div>
                                @error('current_password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr class="my-4 opacity-10">

                            {{-- New Password --}}
                            <div class="mb-4">
                                <label class="form-label">New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-key text-muted"></i></span>
                                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="New strong password">
                                    <button class="input-group-text toggle-password" type="button" data-target="password">
                                        <i class="fas fa-eye text-muted"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Confirm Password --}}
                            <div class="mb-5">
                                <label class="form-label">Confirm New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-check-double text-muted"></i></span>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Repeat new password">
                                    <button class="input-group-text toggle-password" type="button" data-target="password_confirmation">
                                        <i class="fas fa-eye text-muted"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-update">
                                    Save Changes <i class="fas fa-save ms-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('.toggle-password').on('click', function() {
            const targetId = $(this).data('target');
            const targetInput = $('#' + targetId);
            const type = targetInput.attr('type') === 'password' ? 'text' : 'password';
            targetInput.attr('type', type);
            $(this).find('i').toggleClass('fa-eye fa-eye-slash');
        });
    });
</script>
@endpush
@endsection

