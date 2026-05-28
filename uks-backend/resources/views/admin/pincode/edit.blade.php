@extends('admin.layouts.app')
@section('content')
<div class="app-content-wrapper py-20 pb-13">
    <div class="container">
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">Edit Pincode</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('pincode.index') }}">Pincodes</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex align-items-center justify-content-end gap-2">
                <button type="submit" form="pincodeForm" class="btn btn-primary d-flex align-items-center gap-2">
                    Update Pincode
                </button>
            </div>
        </div>

        <form id="pincodeForm" action="{{ route('pincode.update', $pincode->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="page-content">
                <div class="row">
                    <div class="col-md-8 mx-auto">
                        <div class="pure-card rounded-custom card-bg shadow-custom">
                            <div class="pure-card-header">
                                <h3 class="pure-card-title m-0">Area Information</h3>
                            </div>
                            <div class="pure-card-body">
                                <div class="row gy-4">
                                    <div class="col-md-12">
                                        <label class="form-label">Pincode</label>
                                        <input type="text" name="pincode" class="form-control @error('pincode') is-invalid @enderror" value="{{ old('pincode', $pincode->pincode) }}" placeholder="Enter 6 digit pincode" maxlength="6">
                                        @error('pincode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Area Name</label>
                                        <input type="text" name="area_name" class="form-control @error('area_name') is-invalid @enderror" value="{{ old('area_name', $pincode->area_name) }}" placeholder="Enter area name">
                                        @error('area_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Serviceable</label>
                                        <select name="is_serviceable" class="form-select @error('is_serviceable') is-invalid @enderror">
                                            <option value="1" {{ old('is_serviceable', $pincode->is_serviceable) == '1' ? 'selected' : '' }}>Yes</option>
                                            <option value="0" {{ old('is_serviceable', $pincode->is_serviceable) == '0' ? 'selected' : '' }}>No</option>
                                        </select>
                                        @error('is_serviceable') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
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
