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
                    <h2 class="fw-semibold fs-7">Add New Food Item</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('vendor.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add Food</li>
                        </ol>
                    </nav>
                </div>

                <div>
                    <button type="submit" form="foodForm" class="btn btn-primary px-4">
                        <i class="fa fa-save me-2"></i> Save Food Item
                    </button>
                </div>
            </div>

            <form id="foodForm" action="{{ route('food-items.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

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
                                    <option value="">Select Menu</option>
                                    @foreach ($menus as $menu)
                                        <option value="{{ $menu->id }}">{{ $menu->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Food Name</label>
                                <input type="text" name="name" class="form-control form-control-lg"
                                    placeholder="e.g. Chicken 65" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">General Description</label>
                                <textarea name="description" id="food_editor" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Pricing & Units -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-semibold mb-0">Pricing & Variants</h5>
                    <button type="button" id="add-variant" class="btn btn-outline-success btn-sm px-3">
                        <i class="fa fa-plus-circle me-1"></i> Add Another Unit
                    </button>
                </div>

                <div id="variant-wrapper">
                    <!-- Template for Variant Block -->
                    <div class="variant-box card shadow-sm mb-4 border-0 rounded-custom p-5">
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">Unit Type</label>
                                    <input type="text" name="variants[0][unit]" class="form-control"
                                        placeholder="Full / Half" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">MRP</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" name="variants[0][mrp]" class="form-control"
                                            placeholder="0.00" required>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">Selling Price</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" name="variants[0][price]" class="form-control"
                                            placeholder="0.00" required>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">Status</label>
                                    <select name="variants[0][available]" class="form-select text-success fw-bold">
                                        <option value="1">Available</option>
                                        <option value="0">Out of Stock</option>
                                    </select>
                                </div>
                                <div class="col-md-5 d-flex align-items-end justify-content-end">
                                    <button type="button" class="btn btn-light text-danger remove-variant"
                                        style="display:none;">
                                        <i class="fa fa-trash-alt me-1"></i> Remove
                                    </button>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Variant Description</label>
                                    <textarea name="variants[0][description]" class="form-control variant-editor"></textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Product Gallery (Select multiple)</label>
                                    <div class="file-upload-wrapper">
                                        <i class="fa fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                                        <p class="mb-0 text-muted">Click to upload images</p>
                                        <input type="file" name="variants[0][images][]" multiple class="image-input"
                                            accept="image/*">
                                    </div>
                                    <div class="preview-container"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

    <script>
        let variantIndex = 1;

        // Helper to initialize CKEditor
        function initEditor(element) {
            ClassicEditor.create(element, {
                toolbar: ['bold', 'italic', 'link', 'bulletedList', 'numberedList', 'undo', 'redo']
            }).catch(error => console.error(error));
        }

        // Initialize the main editor
        initEditor(document.querySelector('#food_editor'));
        // Initialize the first variant editor
        initEditor(document.querySelector('.variant-editor'));

        // Handle Multiple Image Previews
        $(document).on('change', '.image-input', function(e) {
            const container = $(this).closest('.col-md-6').find('.preview-container');
            container.empty();

            if (this.files) {
                Array.from(this.files).forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        container.append(
                            `<img src="${e.target.result}" class="preview-image shadow-sm">`);
                    }
                    reader.readAsDataURL(file);
                });
            }
        });

        // Add New Variant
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
                        <label class="form-label fw-bold">Product Gallery (Select multiple)</label>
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

        // Remove Variant
        $(document).on('click', '.remove-variant', function() {
            $(this).closest('.variant-box').fadeOut(300, function() {
                $(this).remove();
            });
        });
    </script>
@endpush
