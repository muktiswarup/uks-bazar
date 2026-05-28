@extends('vendor.layouts.app')

@section('content')
    <div class="app-content-wrapper pt-13 pb-13">
        <div class="container">

            <!-- Breadcrumb Start -->
            <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
                <div>
                    <h2 class="fw-semibold fs-7">Edit Addon Category</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('vendor.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('addon-categories.index') }}">Addon Categories</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Category</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('addon-categories.index') }}" class="btn btn-outline-secondary shadow-sm px-4">
                        <i class="fa fa-arrow-left me-1"></i> Back to List
                    </a>
                </div>
            </div>

            <!-- Page Content Start -->
            <div class="page-content">
                <div class="row">
                    <div class="col-lg-12 mx-auto p-5">
                        <div class="pure-card rounded-custom card-bg shadow-custom p-5">

                            <div class="pure-card-header border-bottom p-4">
                                <h3 class="pure-card-title d-flex align-items-center gap-2 m-0">
                                    <span class="text-primary d-flex align-items-center">
                                        <i class="fa fa-edit"></i>
                                    </span>
                                    Modify: {{ $addonCategory->name }}
                                </h3>
                            </div>

                            <div class="pure-card-body p-4">
                                <form action="{{ route('addon-categories.update', $addonCategory->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="row g-4">
                                        <!-- Category Name -->
                                        <div class="col-12">
                                            <label for="name" class="form-label fw-bold">Category Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" id="name"
                                                class="form-control @error('name') is-invalid @enderror"
                                                value="{{ old('name', $addonCategory->name) }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Min Select -->
                                        <div class="col-md-6">
                                            <label for="min_select" class="form-label fw-bold">Minimum Selection <span class="text-danger">*</span></label>
                                            <input type="number" name="min_select" id="min_select"
                                                class="form-control @error('min_select') is-invalid @enderror"
                                                min="0" value="{{ old('min_select', $addonCategory->min_select) }}" required>
                                            @error('min_select')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Max Select -->
                                        <div class="col-md-6">
                                            <label for="max_select" class="form-label fw-bold">Maximum Selection <span class="text-danger">*</span></label>
                                            <input type="number" name="max_select" id="max_select"
                                                class="form-control @error('max_select') is-invalid @enderror"
                                                min="1" value="{{ old('max_select', $addonCategory->max_select) }}" required>
                                            @error('max_select')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Status -->
                                        <div class="col-md-12">
                                            <label for="status" class="form-label fw-bold">Status</label>
                                            <select name="status" id="status" class="form-select">
                                                <option value="1" {{ old('status', $addonCategory->status) == 1 ? 'selected' : '' }}>Active</option>
                                                <option value="0" {{ old('status', $addonCategory->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="col-12 mt-5">
                                            <div class="d-flex gap-3">
                                                <button type="submit" class="btn btn-primary px-5 py-2 shadow-sm">
                                                    <i class="fa fa-sync me-1"></i> Update Category
                                                </button>
                                                <a href="{{ route('addon-categories.index') }}" class="btn btn-light px-4 py-2 border">
                                                    Cancel
                                                </a>
                                            </div>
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
@endsection
