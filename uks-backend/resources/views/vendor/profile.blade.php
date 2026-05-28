@extends('vendor.layouts.app')
@section('content')
<div class="app-content-wrapper py-20 pb-13">
    <div class="container">
        <!-- Breadcrumb Start -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">Vendor Profile</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('vendor.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Vendor Profile</li>
                    </ol>
                </nav>
            </div>

            <!-- Top Submit Button -->
            <div class="d-flex align-items-center justify-content-end gap-2">
                <button type="submit" form="vendorProfileForm" class="btn btn-primary d-flex align-items-center gap-2">
                    Update Profile
                </button>
            </div>
        </div>
        <!-- Breadcrumb End -->

        <form id="vendorProfileForm" action="{{ route('vendor.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="page-content">
                <div class="row gy-5 mb-5">
                    <div class="col-md-12 col-lg-10">
                        <div class="pure-card rounded-custom card-bg shadow-custom">
                            <div class="pure-card-header">
                                <h3 class="pure-card-title m-0">Edit Profile</h3>
                            </div>

                            <div class="pure-card-body">
                                {{-- Success Message --}}
                                @if (session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                <div class="row gy-4">
                                    {{-- Name --}}
                                    <div class="col-md-6">
                                        <label class="form-label">Name</label>
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $vendor->name) }}">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Email --}}
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="mail" class="form-control @error('mail') is-invalid @enderror" value="{{ old('mail', $vendor->mail) }}">
                                        @error('mail')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Contact & Shop --}}
                                    <div class="col-md-6">
                                        <label class="form-label">Contact</label>
                                        <input type="text" name="contact" class="form-control" value="{{ old('contact', $vendor->contact) }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Shop Name</label>
                                        <input type="text" name="shop" class="form-control" value="{{ old('shop', $vendor->shop) }}">
                                    </div>

                                    {{-- Address --}}
                                    <div class="col-md-12">
                                        <label class="form-label">Address</label>
                                        <textarea name="address" class="form-control" rows="3">{{ old('address', $vendor->address) }}</textarea>
                                    </div>

                                    {{-- GST & Bank Info --}}
                                    <div class="col-md-6">
                                        <label class="form-label">GST Number</label>
                                        <input type="text" name="gst" class="form-control" value="{{ old('gst', $vendor->gst) }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Bank Name</label>
                                        <input type="text" name="bank" class="form-control" value="{{ old('bank', $vendor->bank) }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">IFSC Code</label>
                                        <input type="text" name="ifsc" class="form-control" value="{{ old('ifsc', $vendor->ifsc) }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Gender</label>
                                        <select name="gender" class="form-control">
                                            <option value="Male" {{ old('gender', $vendor->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" {{ old('gender', $vendor->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                        </select>
                                    </div>

                                    {{-- Location Info --}}
                                    <div class="col-md-4">
                                        <label class="form-label">State</label>
                                        <input type="text" name="state" class="form-control" value="{{ old('state', $vendor->state) }}">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">District</label>
                                        <input type="text" name="district" class="form-control" value="{{ old('district', $vendor->district) }}">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Pincode</label>
                                        <input type="text" name="pincode" class="form-control" value="{{ old('pincode', $vendor->pincode) }}">
                                    </div>

                                    {{-- File Uploads --}}
                                    @php
                                        $documents = [
                                            'aadhar_image' => 'Aadhar Image',
                                            'pan_image' => 'PAN Image',
                                            'license_image' => 'License Image',
                                            'gst_doc' => 'GST Document'
                                        ];
                                    @endphp

                                    @foreach($documents as $field => $label)
                                        <div class="col-md-6">
                                            <label class="form-label">{{ $label }}</label>
                                            <input type="file" name="{{ $field }}" class="form-control">
                                            @if($vendor->$field)
                                                <div class="mt-2">
                                                    <img src="{{ url('storage-file/' . $vendor->$field) }}" width="80" class="rounded border shadow-sm" alt="{{ $label }}">
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
