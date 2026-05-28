@extends('driver.layouts.app')

@section('content')
<div class="profile-section">
    <div class="text-center mb-4">
        <div class="position-relative d-inline-block">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px; font-size: 32px;">
                {{ strtoupper(substr($driver->name, 0, 1)) }}
            </div>
        </div>
        <h4 class="fw-bold mt-3 mb-0">{{ $driver->name }}</h4>
        <p class="text-muted small">{{ $driver->mail }}</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 rounded-4 small mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning border-0 rounded-4 small mb-4">
            {{ session('warning') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-4 small mb-4">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Tabs Navigation -->
    <ul class="nav nav-pills nav-justified mb-4 bg-light p-1 rounded-pill" id="profileTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill py-2 px-3 small" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab">Details</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill py-2 px-3 small" id="docs-tab" data-bs-toggle="tab" data-bs-target="#docs" type="button" role="tab">Documents</button>
        </li>
    </ul>

    <!-- Tabs Content -->
    <div class="tab-content" id="profileTabsContent">
        <!-- Details Tab -->
        <div class="tab-pane fade show active" id="details" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <form action="{{ route('driver.profile.update') }}" method="POST">
                    @csrf
                    <h6 class="fw-bold mb-3">Personal Information</h6>
                    <div class="mb-3">
                        <label class="small fw-bold text-muted">Full Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $driver->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-muted">Email Address</label>
                        <input type="email" name="mail" class="form-control" value="{{ old('mail', $driver->mail) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-muted">Gender</label>
                        <select name="gender" class="form-select rounded-3">
                            <option value="Male" {{ $driver->gender == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ $driver->gender == 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ $driver->gender == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <hr class="my-4 opacity-50">

                    <h6 class="fw-bold mb-3">Service Area & Address</h6>
                    <div class="mb-3">
                        <label class="small fw-bold text-muted">Full Address</label>
                        <textarea name="address" class="form-control" rows="2" required>{{ old('address', $driver->address) }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="small fw-bold text-muted">State</label>
                            <input type="text" name="state" class="form-control" value="{{ old('state', $driver->state) }}" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="small fw-bold text-muted">Pincode</label>
                            <input type="number" name="pincode" class="form-control" value="{{ old('pincode', $driver->pincode) }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-muted">District</label>
                        <input type="text" name="district" class="form-control" value="{{ old('district', $driver->district) }}" required>
                    </div>

                    <hr class="my-4 opacity-50">

                    <h6 class="fw-bold mb-3">Bank Details</h6>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="small fw-bold text-muted">Bank Name</label>
                            <input type="text" name="bank" class="form-control" value="{{ old('bank', $driver->bank) }}" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="small fw-bold text-muted">IFSC Code</label>
                            <input type="text" name="ifsc" class="form-control" value="{{ old('ifsc', $driver->ifsc) }}" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-4 fw-bold mt-3">
                        Update Profile <i class="fa fa-sync ms-2"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Documents Tab -->
        <div class="tab-pane fade" id="docs" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <form action="{{ route('driver.profile.update_documents') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <h6 class="fw-bold mb-3">Manage Documents</h6>
                    <p class="text-muted small mb-4">Upload new copies to update existing documents.</p>

                    <!-- Aadhar -->
                    <div class="doc-card mb-4 p-3 border rounded-3 bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold">Aadhar Card</span>
                            @if($driver->aadhar_image)
                                <a href="{{ url('storage-file/' . $driver->aadhar_image) }}" target="_blank" class="badge bg-info text-decoration-none rounded-pill">View Current</a>
                            @else
                                <span class="badge bg-secondary rounded-pill">Not Uploaded</span>
                            @endif
                        </div>
                        <input type="file" name="aadhar_image" class="form-control form-control-sm" accept="image/*">
                    </div>

                    <!-- PAN -->
                    <div class="doc-card mb-4 p-3 border rounded-3 bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold">PAN Card</span>
                            @if($driver->pan_image)
                                <a href="{{ url('storage-file/' . $driver->pan_image) }}" target="_blank" class="badge bg-info text-decoration-none rounded-pill">View Current</a>
                            @else
                                <span class="badge bg-secondary rounded-pill">Not Uploaded</span>
                            @endif
                        </div>
                        <input type="file" name="pan_image" class="form-control form-control-sm" accept="image/*">
                    </div>

                    <!-- DL -->
                    <div class="doc-card mb-4 p-3 border rounded-3 bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold">Driving License</span>
                            @if($driver->dl_image)
                                <a href="{{ url('storage-file/' . $driver->dl_image) }}" target="_blank" class="badge bg-info text-decoration-none rounded-pill">View Current</a>
                            @else
                                <span class="badge bg-secondary rounded-pill">Not Uploaded</span>
                            @endif
                        </div>
                        <input type="file" name="dl_image" class="form-control form-control-sm" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-dark w-100 py-3 rounded-4 fw-bold mt-2">
                        Upload Documents <i class="fa fa-upload ms-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .nav-pills .nav-link.active {
        background-color: var(--primary-color);
        color: white;
        box-shadow: 0 4px 10px rgba(251, 100, 27, 0.2);
    }
    .nav-pills .nav-link {
        color: #666;
        font-weight: 600;
    }
    .doc-card {
        transition: all 0.3s ease;
    }
    .doc-card:hover {
        border-color: var(--primary-color) !important;
    }
</style>
@endpush
@endsection
