@extends('vendor.layouts.app')

<style>
    .ck-editor__editable {
        min-height: 150px;
    }

    .variant-card {
        border: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        background: #fff;
    }

    .variant-card:hover {
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
    }

    .preview-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }

    .preview-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #eee;
    }

    .existing-image-wrapper {
        position: relative;
        display: inline-block;
    }

    .file-upload-wrapper {
        position: relative;
        border: 2px dashed #d1d5db;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        background: #f9fafb;
        cursor: pointer;
    }

    .file-upload-wrapper:hover {
        background: #f3f4f6;
        border-color: #3b82f6;
    }

    .file-upload-wrapper input[type="file"] {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }
</style>

@section('content')
    <div class="app-content-wrapper py-20 pb-13">
        <div class="container">

            <!-- Header -->
            <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
                <div>
                    <h2 class="fw-semibold fs-7">Edit Food Item: {{ $foodItem->name }}</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('vendor.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('food-items.index') }}">Food Items</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Food</li>
                        </ol>
                    </nav>
                </div>

                <div>
                    <button type="submit" form="foodForm" class="btn btn-primary px-4 shadow-sm">
                        <i class="fa fa-save me-2"></i> Update Food Item
                    </button>
                </div>
            </div>

            <form id="foodForm" action="{{ route('food-items.update', $foodItem->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Section 1: Basic Information -->
                <div class="card border-0 shadow-sm rounded-custom mb-5 p-5">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-semibold">General Information</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Menu Category</label>
                                <select name="food_menu_id" class="form-select form-select-lg" required>
                                    @foreach ($menus as $menu)
                                        <option value="{{ $menu->id }}" {{ $foodItem->food_menu_id == $menu->id ? 'selected' : '' }}>
                                            {{ $menu->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Food Name</label>
                                <input type="text" name="name" class="form-control form-control-lg" value="{{ $foodItem->name }}" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">General Description</label>
                                <textarea name="description" id="food_editor" class="form-control">{{ $foodItem->description }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Pricing & Units -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-semibold mb-0">Pricing & Variants</h5>
                    <button type="button" id="add-variant" class="btn btn-outline-success btn-sm px-3">
                        <i class="fa fa-plus-circle me-1"></i> Add New Unit
                    </button>
                </div>

                <div id="variant-wrapper">
                    @foreach($foodItem->variants as $index => $variant)
                    <div class="variant-box card shadow-sm mb-4 border-0 rounded-custom p-5">
                        {{-- Hidden ID to track update vs create in Controller --}}
                        <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant->id }}">

                        <div class="card-body p-4">
                            <div class="row g-4">
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">Unit Type</label>
                                    <input type="text" name="variants[{{ $index }}][unit]" class="form-control" value="{{ $variant->unit }}" required>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label fw-bold">MRP</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" name="variants[{{ $index }}][mrp]" class="form-control" value="{{ $variant->mrp }}" required>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">Selling Price</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" name="variants[{{ $index }}][price]" class="form-control" value="{{ $variant->price }}" required>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label fw-bold">Status</label>
                                    <select name="variants[{{ $index }}][available]" class="form-select text-success fw-bold">
                                        <option value="1" {{ $variant->available == 1 ? 'selected' : '' }}>Available</option>
                                        <option value="0" {{ $variant->available == 0 ? 'selected' : '' }}>Out of Stock</option>
                                    </select>
                                </div>

                                <div class="col-md-3 d-flex align-items-end justify-content-end">
                                    <button type="button" class="btn btn-light text-danger remove-variant">
                                        <i class="fa fa-trash-alt me-1"></i> Remove
                                    </button>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Variant Description</label>
                                    <textarea name="variants[{{ $index }}][description]" class="form-control variant-editor">{{ $variant->description ?? '' }}</textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Variant Gallery</label>

                                    <!-- Existing Images -->
                                    <div class="mb-3 d-flex flex-wrap gap-2">
                                        @foreach($variant->images as $img)
                                            <div class="existing-image-wrapper">
                                                <img src="{{ url('storage-file/' . $img->image) }}" class="preview-image shadow-sm border">
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- Upload More -->
                                    <div class="file-upload-wrapper">
                                        <i class="fa fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                                        <p class="mb-0 text-muted">Click to add more images</p>
                                        <input type="file" name="variants[{{ $index }}][images][]" multiple class="image-input" accept="image/*">
                                    </div>
                                    <div class="preview-container"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

    <script>
        // Start index from the current number of variants
        let variantIndex = {{ count($foodItem->variants) }};

        function initEditor(element) {
            ClassicEditor.create(element, {
                toolbar: ['bold', 'italic', 'link', 'bulletedList', 'numberedList', 'undo', 'redo']
            }).catch(error => console.error(error));
        }

        // Initialize Main Food Editor
        initEditor(document.querySelector('#food_editor'));

        // Initialize All Existing Variant Editors
        document.querySelectorAll('.variant-editor').forEach(textarea => {
            initEditor(textarea);
        });

        // Image Preview Handler
        $(document).on('change', '.image-input', function(e) {
            const container = $(this).closest('.col-md-6').find('.preview-container');
            container.empty();

            if (this.files) {
                Array.from(this.files).forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        container.append(`<img src="${e.target.result}" class="preview-image shadow-sm border">`);
                    }
                    reader.readAsDataURL(file);
                });
            }
        });

        // Add New Variant Block
        $('#add-variant').click(function() {
            let html = `
        <div class="variant-box card shadow-sm mb-4 border-0 rounded-custom p-5 animate__animated animate__fadeInUp">
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Unit Type</label>
                        <input type="text" name="variants[${variantIndex}][unit]" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">MRP</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" name="variants[${variantIndex}][mrp]" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Selling Price</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" name="variants[${variantIndex}][price]" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Status</label>
                        <select name="variants[${variantIndex}][available]" class="form-select text-success fw-bold">
                            <option value="1">Available</option>
                            <option value="0">Out of Stock</option>
                        </select>
                    </div>
                    <div class="col-md-5 d-flex align-items-end justify-content-end">
                        <button type="button" class="btn btn-light text-danger remove-variant">
                            <i class="fa fa-trash-alt me-1"></i> Remove
                        </button>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Variant Description</label>
                        <textarea name="variants[${variantIndex}][description]" class="form-control variant-editor" id="editor_${variantIndex}"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Product Gallery (New Images)</label>
                        <div class="file-upload-wrapper">
                            <i class="fa fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                            <p class="mb-0 text-muted">Click to upload images</p>
                            <input type="file" name="variants[${variantIndex}][images][]" multiple class="image-input" accept="image/*">
                        </div>
                        <div class="preview-container"></div>
                    </div>
                </div>
            </div>
        </div>`;

            $('#variant-wrapper').append(html);
            initEditor(document.querySelector(`#editor_${variantIndex}`));
            variantIndex++;
        });

        // Remove Variant Block
        $(document).on('click', '.remove-variant', function() {
            if(confirm('Are you sure you want to remove this variant?')){
                $(this).closest('.variant-box').fadeOut(300, function() {
                    $(this).remove();
                });
            }
        });
    </script>
@endpush
