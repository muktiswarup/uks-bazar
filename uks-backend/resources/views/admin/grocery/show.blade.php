@extends('admin.layouts.app')

@section('content')
<div class="app-content-wrapper pt-13 pb-13">
    <div class="container">
        <!-- Header -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">Product Details</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('grocery.index') }}">Products</a></li>
                        <li class="breadcrumb-item active">View Product</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Product Info -->
        <div class="page-content">
            <div class="row gy-5">
                <div class="col-md-12">
                    <div class="pure-card rounded-custom card-bg shadow-custom">
                        <div class="pure-card-header">
                            <h3 class="pure-card-title m-0">Product Information</h3>
                        </div>
                        <div class="pure-card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="fw-bold d-block small text-muted">Product Name</label>
                                    <p class="mb-0 text-dark fw-semibold">{{ $grocery->product_name }}</p>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="fw-bold d-block small text-muted">Category</label>
                                    <p class="mb-0">{{ $grocery->category->category ?? '-' }}</p>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="fw-bold d-block small text-muted">Vendor</label>
                                    <p class="mb-0">{{ $grocery->vendor->name ?? '-' }}</p>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="fw-bold d-block small text-muted">Minimum Quantity</label>
                                    <p class="mb-0">{{ $grocery->min_qty }}</p>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="fw-bold d-block small text-muted">Maximum Quantity</label>
                                    <p class="mb-0">{{ $grocery->max_qty }}</p>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="fw-bold d-block small text-muted">Delivery Charge</label>
                                    <p class="mb-0 text-primary fw-bold">₹ {{ $grocery->delivery_charge }}</p>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="fw-bold d-block small text-muted">Description</label>
                                    <div class="bg-light p-3 rounded border">
                                        {!! $grocery->description !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Variants Section -->
                <div class="col-md-12">
                    <div class="pure-card rounded-custom card-bg shadow-custom">
                        <div class="pure-card-header">
                            <h3 class="pure-card-title m-0">Product Variants</h3>
                        </div>
                        <div class="pure-card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Price</th>
                                            <th>MRP</th>
                                            <th>Quantity</th>
                                            <th>Unit</th>
                                            <th>Stock</th>
                                            <th>Status</th>
                                            <th>Images</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($grocery->variants as $key => $variant)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td class="fw-bold text-success">₹ {{ $variant->price }}</td>
                                            <td class="text-muted"><del>₹ {{ $variant->mrp }}</del></td>
                                            <td>{{ $variant->quantity }}</td>
                                            <td>{{ $variant->unit }}</td>
                                            <td>{{ $variant->stock }}</td>
                                            <td>
                                                @if($variant->available == 'Available')
                                                <span class="badge bg-success">Available</span>
                                                @else
                                                <span class="badge bg-danger">Out of Stock</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2 flex-wrap">
                                                    @foreach($variant->images as $image)
                                                    <img src="{{ url('storage-file/'.$image->image) }}"
                                                        width="50" height="50"
                                                        class="border"
                                                        style="border-radius:6px; object-fit:cover;"
                                                        alt="Variant Image">
                                                    @endforeach
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection