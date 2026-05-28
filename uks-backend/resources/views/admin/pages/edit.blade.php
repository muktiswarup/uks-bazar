@extends('admin.layouts.app')
@section('content')

<div class="app-content-wrapper py-20 pb-13">
    <div class="container">
        <!-- Header -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">
                    Edit Page
                </h2>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">
                                Home
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            Edit Page
                        </li>
                    </ol>
                </nav>
            </div>

            <div class="d-flex align-items-center justify-content-end gap-2">
                <button type="submit" form="pageForm" class="btn btn-primary d-flex align-items-center gap-2">
                    <svg width="16" height="16" viewBox="0 0 16 16">
                        <path d="M8 1V15" stroke="currentColor" stroke-width="1.5" />
                        <path d="M1 8H15" stroke="currentColor" stroke-width="1.5" />
                    </svg>
                    Update Now
                </button>
            </div>
        </div>

        <!-- Form -->
        <form id="pageForm" action="{{ route('pages.update',$page->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="page-content">
                <div class="row gy-5 mb-5">
                    <!-- Page Info -->
                    <div class="col-md-12 col-lg-8">
                        <div class="pure-card rounded-custom card-bg shadow-custom">
                            <div class="pure-card-header">
                                <h3 class="pure-card-title m-0">
                                    Page Information
                                </h3>
                            </div>
                            <div class="pure-card-body">
                                <div class="row gy-5">
                                    <!-- Page Name -->
                                    <div class="col-md-12">
                                        <label class="form-label">Page Name</label>
                                        <input type="text" class="form-control @error('page_name') is-invalid @enderror" value="{{ old('page_name',$page->page_name) }}" placeholder="Enter page name" disabled>
                                        <input type="hidden" name="page_name" value="{{ old('page_name',$page->page_name) }}">
                                        @error('page_name')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>



                                    <!-- Page Description -->
                                    <div class="col-md-12">
                                        <label class="form-label">
                                            Page Description
                                        </label>

                                        <div>

                                            <div id="toolbar1">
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

                                            <div id="editor1" style="height:250px;">
                                                {!! old('page_description',$page->page_description) !!}
                                            </div>
                                            <input type="hidden" name="page_description" id="page_description">

                                            @error('page_description')
                                                <div class="text-danger mt-2">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>



                                    <!-- Meta Title -->
                                    <div class="col-md-12">
                                        <label class="form-label">Meta Title</label>
                                        <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title',$page->meta_title) }}" placeholder="Meta title">
                                    </div>

                                    <!-- Meta Description -->
                                    <div class="col-md-12">
                                        <label class="form-label">Meta Description</label>
                                        <textarea name="meta_description" class="form-control" rows="3" placeholder="Meta description">{{ old('meta_description',$page->meta_description) }}</textarea>
                                    </div>

                                    <!-- Meta Keywords -->
                                    <div class="col-md-12">
                                        <label class="form-label">
                                            Meta Keywords
                                        </label>
                                        <textarea name="meta_keywords" class="form-control" rows="2" placeholder="Meta keywords">{{ old('meta_keywords',$page->meta_keywords) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Image -->
                    <div class="col-md-12 col-lg-4">
                        <div class="pure-card rounded-custom card-bg shadow-custom">
                            <div class="pure-card-header">
                                <h3 class="pure-card-title m-0">Page Image</h3>
                            </div>

                            <div class="pure-card-body">
                                <div class="pure-img-uploader">
                                    <div class="pure-img-uploader-thumb mb-3">
                                        <img id="previewImage" class="img-fluid" src="{{ $page->image ? url('storage-file/'.$page->image) : asset('assets/image/product/product-1.jpg') }}">
                                    </div>
                                    <input type="file" name="image" id="page-image" class="form-control d-none" accept="image/*">

                                    <label for="page-image" class="pure-img-uploader-label btn btn-sm btn-label-primary mt-3">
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



<!-- Quill Editor -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<script>
    var quill1 = new Quill('#editor1', {
        theme: 'snow',
        modules: {
            toolbar: '#toolbar1'
        }
    });
    document.getElementById('pageForm').onsubmit = function() {
        document.getElementById('page_description').value = quill1.root.innerHTML;
    };
</script>
<script>
    document.getElementById("page-image").addEventListener("change", function(e) {
            let reader = new FileReader();
            reader.onload = function() {
                document.getElementById("previewImage").src = reader.result;
            }
            reader.readAsDataURL(e.target.files[0]);
        });
</script>
@endsection