@extends('vendor.layouts.app')
<style>
    .ck-editor__editable {
        min-height: 200px;
    }
</style>
@section('content')
    <div class="app-content-wrapper py-20 pb-13">
        <div class="container">

            <!-- Breadcrumb Start -->
            <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
                <div>
                    <h2 class="fw-semibold fs-7">Edit Product</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('vendor.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Product</li>
                        </ol>
                    </nav>
                </div>

                <div>
                    <button type="submit" form="productForm" class="btn btn-primary px-4">
                        <i class="fa fa-save me-2"></i> Update Product
                    </button>
                </div>
            </div>

            <!-- Form Start -->
            <form id="productForm" action="{{ route('products.update', $grocery->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="page-content">
                    <div class="row gy-5 mb-5">
                        <!-- LEFT SIDE: Product Information -->
                        <div class="col-md-12 col-lg-8">
                            <div class="pure-card rounded-custom card-bg shadow-custom">
                                <div class="pure-card-header">
                                    <h3 class="pure-card-title">Product Information</h3>
                                </div>
                                <div class="pure-card-body">
                                    <div class="row gy-4">
                                        <div class="col-md-12">
                                            <label class="form-label fw-bold">Product Name</label>
                                            <input type="text" name="product_name" class="form-control" value="{{ $grocery->product_name }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Category</label>
                                            <select name="category_id" id="category_id" class="form-select" required>
                                                <option value="">Select Category</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}" {{ $grocery->category_id == $category->id ? 'selected' : '' }}>{{ $category->category }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Sub Category</label>
                                            <select name="subcategory_id" id="subcategory_id" class="form-select">
                                                <option value="">Select Subcategory</option>
                                                @foreach ($subCategories as $subCat)
                                                    <option value="{{ $subCat->id }}" {{ $grocery->subcategory_id == $subCat->id ? 'selected' : '' }}>{{ $subCat->sub_category }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Description with Editor -->
                                        <div class="col-md-12">
                                            <label class="form-label fw-bold">Description</label>
                                            <textarea name="description" id="editor" class="form-control" placeholder="Detailed description of the product">{{ $grocery->description }}</textarea>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Min Quantity</label>
                                            <input type="number" name="min_qty" class="form-control" value="{{ $grocery->min_qty }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Max Quantity</label>
                                            <input type="number" name="max_qty" class="form-control" value="{{ $grocery->max_qty }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- RIGHT SIDE: Images -->
                        <div class="col-md-12 col-lg-4">
                            <div class="pure-card rounded-custom card-bg shadow-custom">
                                <div class="pure-card-header">
                                    <h3 class="pure-card-title">Product Images</h3>
                                </div>
                                <div class="pure-card-body">
                                    <label class="form-label fw-bold text-primary">Upload Images (Leave empty to keep existing)</label>
                                    <input type="file" name="images[]" multiple class="form-control mb-3" accept="image/*">
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach ($grocery->variants as $variant)
                                            @foreach ($variant->images as $img)
                                                <img src="{{ url('storage-file/' . $img->image) }}" class="rounded shadow-sm" width="60" height="60" style="object-fit: cover;">
                                            @endforeach
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- VARIANTS SECTION -->
                    <div class="pure-card rounded-custom card-bg shadow-custom">
                        <div class="pure-card-header d-flex justify-content-between align-items-center">
                            <h3 class="pure-card-title m-0">Product Variants</h3>
                            <button type="button" id="add-variant" class="btn btn-sm btn-success">
                                <i class="fa fa-plus me-1"></i> Add Variant
                            </button>
                        </div>

                        <div class="pure-card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle" id="variant-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Price (Selling)</th>
                                            <th>MRP (Original)</th>
                                            <th>Quantity (Size)</th>
                                            <th>Unit</th>
                                            <th>Stock Count</th>
                                            <th class="text-center">Open Box</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($grocery->variants as $key => $variant)
                                        <tr>
                                            <input type="hidden" name="variant_id[]" value="{{ $variant->id }}">
                                            <td><input type="number" step="0.01" name="price[]" class="form-control" value="{{ $variant->price }}" required></td>
                                            <td><input type="number" step="0.01" name="mrp[]" class="form-control" value="{{ $variant->mrp }}" required></td>
                                            <td><input type="number" step="0.01" name="quantity[]" class="form-control" value="{{ $variant->quantity }}" required></td>
                                            <td>
                                                <select name="unit[]" class="form-select">
                                                    <option value="Kg" {{ $variant->unit == 'Kg' ? 'selected' : '' }}>Kg</option>
                                                    <option value="Gram" {{ $variant->unit == 'Gram' ? 'selected' : '' }}>Gram</option>
                                                    <option value="Liter" {{ $variant->unit == 'Liter' ? 'selected' : '' }}>Liter</option>
                                                    <option value="GB" {{ $variant->unit == 'GB' ? 'selected' : '' }}>GB</option>
                                                    <option value="TB" {{ $variant->unit == 'TB' ? 'selected' : '' }}>TB</option>
                                                    <option value="Piece" {{ $variant->unit == 'Piece' ? 'selected' : '' }}>Piece</option>
                                                </select>
                                            </td>
                                            <td><input type="number" name="stock[]" class="form-control" value="{{ $variant->stock }}" required></td>
                                            <td class="text-center">
                                                <div class="form-check form-switch d-flex justify-content-center">
                                                    <input type="hidden" name="is_open_box[{{ $key }}]" value="0">
                                                    <input class="form-check-input" type="checkbox" name="is_open_box[{{ $key }}]" value="1" {{ $variant->is_open_box ? 'checked' : '' }}>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-outline-danger btn-sm remove-variant" {{ count($grocery->variants) == 1 && $key == 0 ? 'disabled' : '' }}>
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
{{-- Include CKEditor 5 CDN --}}
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        let variantIndex = {{ count($grocery->variants) }};

        // 1. Initialize CKEditor
        ClassicEditor
            .create(document.querySelector('#editor'), {
                toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo' ]
            })
            .catch(error => {
                console.error(error);
            });

        // 2. AJAX: Load Subcategories
        $('#category_id').on('change', function () {
            var categoryId = $(this).val();
            var subCategoryDropdown = $('#subcategory_id');
            subCategoryDropdown.html('<option value="">Select Subcategory</option>');

            if (categoryId) {
                $.ajax({
                    url: "{{ route('vendor.get-subcategories', ':id') }}".replace(':id', categoryId),
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $.each(data, function (key, value) {
                            subCategoryDropdown.append('<option value="' + value.id + '">' + value.sub_category + '</option>');
                        });
                    }
                });
            }
        });

        // 3. MULTIPLE VARIANTS: Add New Row
        $('#add-variant').on('click', function () {
            var newRow = `
                <tr>
                    <input type="hidden" name="variant_id[]" value="">
                    <td><input type="number" step="0.01" name="price[]" class="form-control" required></td>
                    <td><input type="number" step="0.01" name="mrp[]" class="form-control" required></td>
                    <td><input type="number" step="0.01" name="quantity[]" class="form-control" required></td>
                    <td>
                        <select name="unit[]" class="form-select">
                            <option value="Kg">Kg</option>
                            <option value="Gram">Gram</option>
                            <option value="Liter">Liter</option>
                            <option value="GB">GB</option>
                            <option value="TB">TB</option>
                            <option value="Piece">Piece</option>
                        </select>
                    </td>
                    <td><input type="number" name="stock[]" class="form-control" required></td>
                    <td class="text-center">
                        <div class="form-check form-switch d-flex justify-content-center">
                            <input type="hidden" name="is_open_box[${variantIndex}]" value="0">
                            <input class="form-check-input" type="checkbox" name="is_open_box[${variantIndex}]" value="1">
                        </div>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-outline-danger btn-sm remove-variant">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>`;
            variantIndex++;

            $('#variant-table tbody').append(newRow);
        });

        // 4. MULTIPLE VARIANTS: Remove Row
        $(document).on('click', '.remove-variant', function () {
            $(this).closest('tr').remove();
        });

    });
</script>
@endpush
