@extends('admin.layouts.app')
@section('content')
<div class="app-content-wrapper py-20 pb-13">
    <div class="container">
        <!-- Header -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">Edit Category</h2>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Edit Category
                        </li>
                    </ol>
                </nav>
            </div>

            <div class="d-flex align-items-center justify-content-end gap-2">
                <button type="submit" form="categoryForm" class="btn btn-primary d-flex align-items-center gap-2">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 1V15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M1 8H15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>

                    Update Now
                </button>
            </div>
        </div>

        <!-- Form -->
        <form id="categoryForm" action="{{ route('grocery_cats.update', $cat->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="page-content">
                <div class="row gy-5 mb-5">
                    <!-- Category Info -->
                    <div class="col-md-12 col-lg-8">
                        <div class="pure-card rounded-custom card-bg shadow-custom">
                            <div class="pure-card-header">
                                <h3 class="pure-card-title m-0">
                                    Product Information
                                </h3>
                            </div>
                            <div class="pure-card-body">
                                <div class="row gy-5">
                                    <!-- Category Title -->
                                    <div class="col-md-12">
                                        <label class="form-label">Category Title</label>
                                        <input type="text" name="category" class="form-control @error('category') is-invalid @enderror" value="{{ old('category', $cat->category) }}" placeholder="Enter category title">
                                        @error('category')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <!-- Meta Title -->
                                    <div class="col-md-12">
                                        <label class="form-label">Meta Title</label>
                                        <input type="text" name="meta_title" class="form-control @error('meta_title') is-invalid @enderror" value="{{ old('meta_title', $cat->meta_title) }}" placeholder="Meta title">
                                        @error('meta_title')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <!-- Meta Description -->
                                    <div class="col-md-12">
                                        <label class="form-label">Meta Description</label>
                                        <div>
                                            <div id="toolbar">
                                                <span class="ql-formats">
                                                    <select class="ql-header">
                                                        <option value="1">Heading</option>
                                                        <option value="2">Subheading</option>
                                                        <option selected>Normal</option>
                                                    </select>
                                                </span>
                                                <span class="ql-formats">
                                                    <button class="ql-bold"></button>
                                                    <button class="ql-italic"></button>
                                                    <button class="ql-underline"></button>
                                                </span>
                                                <span class="ql-formats">
                                                    <button class="ql-list" value="ordered"></button>
                                                    <button class="ql-list" value="bullet"></button>
                                                </span>
                                                <span class="ql-formats">
                                                    <button class="ql-clean"></button>
                                                </span>
                                            </div>
                                            <!-- Quill Editor -->
                                            <div id="editor" style="height:200px;">
                                                {!! old('meta_description', $cat->meta_description) !!}
                                            </div>
                                            <input type="hidden" name="meta_description" id="meta_description">
                                            @error('meta_description')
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
                    <!-- Thumbnail -->
                    <div class="col-md-12 col-lg-4">
                        <div class="pure-card rounded-custom card-bg shadow-custom">
                            <div class="pure-card-header">
                                <h3 class="pure-card-title m-0">
                                    Category Thumbnail
                                </h3>
                            </div>
                            <div class="pure-card-body">
                                <div class="pure-img-uploader">
                                    <div class="pure-img-uploader-thumb mb-3">
                                        <img
                                            id="previewImage"
                                            class="img-fluid"
                                            src="{{ $cat->img ? url('storage-file/'.$cat->img) : asset('assets/image/product/product-1.jpg') }}">
                                    </div>
                                    <input type="file" name="img" id="product-thumbnail" class="form-control d-none @error('img') is-invalid @enderror" accept="image/*">

                                    <label for="product-thumbnail" class="pure-img-uploader-label btn btn-sm btn-label-primary mt-3">
                                        Upload Image
                                    </label>

                                    @error('img')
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

<!-- Quill -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<script>
    var quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
            toolbar: '#toolbar'
        }
    });

    document.getElementById('categoryForm').onsubmit = function() {
        document.getElementById('meta_description').value =
            quill.root.innerHTML;
    };
</script>

<script>
    document.getElementById("product-thumbnail")
        .addEventListener("change", function(e) {

            let reader = new FileReader();

            reader.onload = function() {
                document.getElementById("previewImage").src =
                    reader.result;
            }

            reader.readAsDataURL(e.target.files[0]);

        });
</script>

@endsection