@extends('admin.layouts.app')
@section('content')
<div class="app-content-wrapper py-20 pb-13">
    <div class="container">
        <!-- Header -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">
                    Add New Banner
                </h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">

                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">
                                Home
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            Add New Banner
                        </li>

                    </ol>
                </nav>
            </div>
            <div class="d-flex align-items-center justify-content-end gap-2">
                <button type="submit"
                    form="bannerForm"
                    class="btn btn-primary d-flex align-items-center gap-2">
                    Publish Now
                </button>
            </div>
        </div>
        <!-- Form -->
        <form id="bannerForm" action="{{ route('banner.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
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
                                            <option value="1" {{ old('banner_type') == 1 ? 'selected' : '' }}>Product Banner</option>
                                            <option value="2" {{ old('banner_type') == 2 ? 'selected' : '' }}>Restaurant Banner</option>
                                            <option value="3" {{ old('banner_type') == 3 ? 'selected' : '' }}>Product Offer Banner</option>
                                            <option value="4" {{ old('banner_type') == 4 ? 'selected' : '' }}>Restaurant Offer Banner</option>
                                        </select>
                                        @error('banner_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- Title -->
                                    <div class="col-md-12">
                                        <label class="form-label"> Banner Title </label>
                                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="Enter banner title">
                                        @error('title')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <!-- Subtitle -->
                                    <div class="col-md-12">
                                        <label class="form-label">Subtitle</label>
                                        <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle') }}" placeholder="Enter subtitle">
                                    </div>
                                    <!-- Button Text -->
                                    <div class="col-md-6">
                                        <label class="form-label">Button Text</label>
                                        <input type="text" name="button_text" class="form-control" value="{{ old('button_text') }}" placeholder="Shop Now">
                                    </div>

                                    <!-- Button Link -->
                                    <div class="col-md-6">
                                        <label class="form-label"> Button Link </label>
                                        <input type="text" name="button_link" class="form-control" value="{{ old('button_link') }}" placeholder="https://">
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-6">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-control">
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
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
                                                {!! old('description') !!}
                                            </div>
                                            <input type="hidden" name="description" id="description">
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
                                        <img id="previewImage" class="img-fluid" src="">
                                    </div>

                                    <input type="file" name="image" id="banner-image" class="form-control d-none" accept="image/*">
                                    <label for="banner-image" class="pure-img-uploader-label btn btn-sm btn-label-primary mt-3">
                                        Upload Image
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

    document.getElementById('bannerForm').onsubmit = function() {
        document.getElementById('description').value = quill.root.innerHTML;
    };
</script>
<script>
    document.getElementById("banner-image")
        .addEventListener("change", function(e) {
            let reader = new FileReader();
            reader.onload = function() {
                document.getElementById("previewImage").src = reader.result;
            }
            reader.readAsDataURL(e.target.files[0]);
        });
</script>

@endsection
