@extends('admin.layouts.app')
@section('content')
<div class="app-content-wrapper py-20 pb-13">
    <div class="container">
        <!-- Header -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">
                    Edit Banner
                </h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('banner.index') }}">Banners</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Edit Banner
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex align-items-center justify-content-end gap-2">
                <button type="submit"
                    form="bannerForm"
                    class="btn btn-primary d-flex align-items-center gap-2">
                    Update Banner
                </button>
            </div>
        </div>

        <!-- Form: Changed action to update and added @method('PUT') -->
        <form id="bannerForm" action="{{ route('banner.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="page-content">
                <div class="row gy-5 mb-5">
                    <!-- Banner Info -->
                    <div class="col-md-12 col-lg-8">
                        <div class="pure-card rounded-custom card-bg shadow-custom">
                            <div class="pure-card-header">
                                <h3 class="pure-card-title m-0">
                                    Banner Information
                                </h3>
                            </div>
                            <div class="pure-card-body">
                                <div class="row gy-5">
                                    <div class="col-md-12">
                                        <label class="form-label fw-bold">Banner Type</label>
                                        <select name="banner_type" class="form-control @error('banner_type') is-invalid @enderror">
                                            <option value="">Select Banner Type</option>
                                            <option value="1" {{ old('banner_type', $banner->banner_type) == 1 ? 'selected' : '' }}>Product Banner</option>
                                            <option value="2" {{ old('banner_type', $banner->banner_type) == 2 ? 'selected' : '' }}>Restaurant Banner</option>
                                            <option value="3" {{ old('banner_type', $banner->banner_type) == 3 ? 'selected' : '' }}>Product Offer Banner</option>
                                            <option value="4" {{ old('banner_type', $banner->banner_type) == 4 ? 'selected' : '' }}>Restaurant Offer Banner</option>
                                        </select>
                                        @error('banner_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- Title -->
                                    <div class="col-md-12">
                                        <label class="form-label"> Banner Title </label>
                                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                            value="{{ old('title', $banner->title) }}" placeholder="Enter banner title">
                                        @error('title')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <!-- Subtitle -->
                                    <div class="col-md-12">
                                        <label class="form-label">Subtitle</label>
                                        <input type="text" name="subtitle" class="form-control"
                                            value="{{ old('subtitle', $banner->subtitle) }}" placeholder="Enter subtitle">
                                    </div>
                                    <!-- Button Text -->
                                    <div class="col-md-6">
                                        <label class="form-label">Button Text</label>
                                        <input type="text" name="button_text" class="form-control"
                                            value="{{ old('button_text', $banner->button_text) }}" placeholder="Shop Now">
                                    </div>

                                    <!-- Button Link -->
                                    <div class="col-md-6">
                                        <label class="form-label"> Button Link </label>
                                        <input type="text" name="button_link" class="form-control"
                                            value="{{ old('button_link', $banner->button_link) }}" placeholder="https://">
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-6">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-control">
                                            <option value="1" {{ old('status', $banner->status) == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status', $banner->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                    <!-- Description -->
                                    <div class="col-md-12">
                                        <label class="form-label">
                                            Description
                                        </label>
                                        <div>
                                            <div id="toolbar">
                                                <span class="ql-formats">
                                                    <select class="ql-header"></select>
                                                    <button class="ql-bold"></button>
                                                    <button class="ql-italic"></button>
                                                    <button class="ql-underline"></button>
                                                    <button class="ql-list" value="ordered"></button>
                                                    <button class="ql-list" value="bullet"></button>
                                                </span>
                                            </div>
                                            <div id="editor" style="height:200px;">
                                                {!! old('description', $banner->description) !!}
                                            </div>
                                            <!-- Pre-fill hidden input for Quill -->
                                            <input type="hidden" name="description" id="description" value="{{ old('description', $banner->description) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Banner Image -->
                    <div class="col-md-12 col-lg-4">
                        <div class="pure-card rounded-custom card-bg shadow-custom">
                            <div class="pure-card-header">
                                <h3 class="pure-card-title m-0">
                                    Banner Image
                                </h3>
                            </div>

                            <div class="pure-card-body">
                                <div class="pure-img-uploader">
                                    <div class="pure-img-uploader-thumb mb-3">
                                        <!-- Show existing banner image if it exists -->
                                        <img id="previewImage" class="img-fluid"
                                            src="{{ $banner->image ? url('storage-file/'.$banner->image) : asset('assets/image/product/product-1.jpg') }}">
                                    </div>

                                    <input type="file" name="image" id="banner-image" class="form-control d-none" accept="image/*">
                                    <label for="banner-image" class="pure-img-uploader-label btn btn-sm btn-label-primary mt-3">
                                        Change Image
                                    </label>
                                    @error('image')
                                        <div class="text-danger mt-2">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Quill Editor -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    var quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
            toolbar: '#toolbar'
        }
    });

    // Populate hidden input before submit
    document.getElementById('bannerForm').onsubmit = function() {
        document.getElementById('description').value = quill.root.innerHTML;
    };
</script>
<script>
    // Live preview for image selection
    document.getElementById("banner-image")
        .addEventListener("change", function(e) {
            if (e.target.files && e.target.files[0]) {
                let reader = new FileReader();
                reader.onload = function() {
                    document.getElementById("previewImage").src = reader.result;
                }
                reader.readAsDataURL(e.target.files[0]);
            }
        });
</script>

@endsection
