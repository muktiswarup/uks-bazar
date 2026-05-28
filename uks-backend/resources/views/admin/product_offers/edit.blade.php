@extends('admin.layouts.app')
@section('content')
<div class="app-content-wrapper py-20 pb-13">
    <div class="container">
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">Edit Product Offer</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('product-offers.index') }}">Product Offers</a></li>
                        <li class="breadcrumb-item active">Edit Offer</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex align-items-center justify-content-end gap-2">
                <button type="submit" form="offerForm" class="btn btn-primary">Update Offer</button>
            </div>
        </div>

        <form id="offerForm" action="{{ route('product-offers.update', $offer->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="page-content">
                <div class="row">
                    <div class="col-12">
                        <div class="pure-card rounded-custom card-bg shadow-custom">
                            <div class="pure-card-header">
                                <h3 class="pure-card-title m-0">Offer Details</h3>
                            </div>
                            <div class="pure-card-body">
                                <div class="row gy-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Offer Title</label>
                                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $offer->title) }}" placeholder="e.g. Summer Bonanza">
                                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Minimum Purchase Amount (₹)</label>
                                        <input type="number" step="0.01" name="min_amount" class="form-control @error('min_amount') is-invalid @enderror" value="{{ old('min_amount', $offer->min_amount) }}" placeholder="0.00">
                                        @error('min_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Apply to Category</label>
                                        <select name="grocery_cat_id" id="category_id" class="form-control @error('grocery_cat_id') is-invalid @enderror">
                                            <option value="">Select Category</option>
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}" {{ old('grocery_cat_id', $offer->grocery_cat_id) == $cat->id ? 'selected' : '' }}>{{ $cat->category }}</option>
                                            @endforeach
                                        </select>
                                        @error('grocery_cat_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Free Product</label>
                                        <select name="free_grocery_id" id="free_grocery_id" class="form-control @error('free_grocery_id') is-invalid @enderror">
                                            <option value="">Select Product</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" {{ old('free_grocery_id', $offer->free_grocery_id) == $product->id ? 'selected' : '' }}>{{ $product->product_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('free_grocery_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Free Variant</label>
                                        <select name="free_variant_id" id="free_variant_id" class="form-control @error('free_variant_id') is-invalid @enderror">
                                            <option value="">Select Variant</option>
                                            @foreach($variants as $variant)
                                                <option value="{{ $variant->id }}" {{ old('free_variant_id', $offer->free_variant_id) == $variant->id ? 'selected' : '' }}>{{ $variant->quantity }} {{ $variant->unit }}</option>
                                            @endforeach
                                        </select>
                                        @error('free_variant_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Free Quantity</label>
                                        <input type="number" name="free_quantity" class="form-control @error('free_quantity') is-invalid @enderror" value="{{ old('free_quantity', $offer->free_quantity) }}" min="1">
                                        @error('free_quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-control">
                                            <option value="1" {{ old('status', $offer->status) == '1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status', $offer->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#category_id').on('change', function() {
        var categoryId = $(this).val();
        $('#free_grocery_id').html('<option value="">Loading...</option>');
        $('#free_variant_id').html('<option value="">Select Product First</option>');
        
        if (categoryId) {
            $.ajax({
                url: '/admin/product-offers/get-products/' + categoryId,
                type: 'GET',
                success: function(data) {
                    $('#free_grocery_id').html('<option value="">Select Product</option>');
                    $.each(data, function(key, product) {
                        $('#free_grocery_id').append('<option value="' + product.id + '">' + product.product_name + '</option>');
                    });
                }
            });
        }
    });

    $('#free_grocery_id').on('change', function() {
        var productId = $(this).val();
        $('#free_variant_id').html('<option value="">Loading...</option>');
        
        if (productId) {
            $.ajax({
                url: '/admin/product-offers/get-variants/' + productId,
                type: 'GET',
                success: function(data) {
                    $('#free_variant_id').html('<option value="">Select Variant</option>');
                    $.each(data, function(key, variant) {
                        $('#free_variant_id').append('<option value="' + variant.id + '">' + variant.quantity + ' ' + variant.unit + '</option>');
                    });
                }
            });
        }
    });
});
</script>
@endsection
