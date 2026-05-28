@extends('admin.layouts.app')
@section('content')
<div class="app-content-wrapper py-20 pb-13">
    <div class="container">
        <!-- Header -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">Add New Sub Category</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Add New Sub Category
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex align-items-center justify-content-end gap-2">
                <button type="submit"
                    form="categoryForm"
                    class="btn btn-primary d-flex align-items-center gap-2">
                    Publish Now
                </button>
            </div>
        </div>

        <!-- Form -->
        <form id="categoryForm" action="{{ route('grocery-sub-category.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="page-content">
                <div class="row gy-5 mb-5">
                    <div class="col-md-12 col-lg-8">
                        <div class="pure-card rounded-custom card-bg shadow-custom">
                            <div class="pure-card-header">
                                <h3 class="pure-card-title m-0">
                                    Sub Category Information
                                </h3>
                            </div>
                            <div class="pure-card-body">
                                <div class="row gy-5">
                                    <!-- Category Dropdown -->
                                    <div class="col-md-12">
                                        <label class="form-label">Select Category</label>
                                        <select name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}">
                                                    {{ $category->category }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Sub Category Name</label>
                                        <input type="text" name="sub_category" class="form-control @error('sub_category') is-invalid @enderror" value="{{ old('sub_category') }}" placeholder="Enter sub category name">
                                        @error('sub_category')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <!-- Meta Title -->
                                    <div class="col-md-12">
                                        <label class="form-label">Meta Title </label>
                                        <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title') }}" placeholder="Meta title">
                                    </div>

                                    <!-- Meta Description -->
                                    <div class="col-md-12">
                                        <label class="form-label">
                                            Meta Description
                                        </label>

                                        <div id="editor" style="height:200px;">
                                            {!! old('meta_description') !!}
                                        </div>

                                        <input type="hidden"
                                            name="meta_description"
                                            id="meta_description">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Image -->
                    <div class="col-md-12 col-lg-4">
                        <div class="pure-card rounded-custom card-bg shadow-custom">
                            <div class="pure-card-header">
                                <h3 class="pure-card-title m-0">
                                    Sub Category Thumbnail
                                </h3>
                            </div>
                            <div class="pure-card-body">
                                <div class="pure-img-uploader">
                                    <div class="pure-img-uploader-thumb mb-3">
                                        <img id="previewImage" class="img-fluid" src="{{ asset('assets/image/product/product-1.jpg') }}">
                                    </div>
                                    <input type="file"
                                        name="img"
                                        id="product-thumbnail"
                                        class="form-control d-none"
                                        accept="image/*">

                                    <label for="product-thumbnail" class="pure-img-uploader-label btn btn-sm btn-label-primary mt-3">
                                        Upload Image
                                    </label>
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
        theme: 'snow'
    });

    document.getElementById('categoryForm').onsubmit = function() {
        document.getElementById('meta_description').value = quill.root.innerHTML;
    };
</script>

<script>
    document.getElementById("product-thumbnail")
        .addEventListener("change", function(e) {
            let reader = new FileReader();
            reader.onload = function() {
                document.getElementById("previewImage").src = reader.result;
            }
            reader.readAsDataURL(e.target.files[0]);
        });
</script>

@endsection