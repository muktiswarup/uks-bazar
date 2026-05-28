@extends('vendor.layouts.app')

@section('content')
<div class="app-content-wrapper pt-13 pb-13">
    <div class="container">

        <!-- Breadcrumb Start -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">Product Inventory</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('vendor.dashboard') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            All Products
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Breadcrumb End -->

        <!-- Page Content Start -->
        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="pure-card rounded-custom card-bg shadow-custom">

                        <div class="pure-card-header d-flex flex-wrap align-items-center justify-content-between gap-7">
                            <h3 class="pure-card-title d-flex align-items-center gap-2 m-0">
                                <span class="text-primary d-flex align-items-center">
                                    <i class="fa fa-box"></i>
                                </span>
                                All Products
                            </h3>
                        </div>

                        <div class="pure-card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle" id="data-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 50px;">#</th>
                                            <th>Image</th>
                                            <th>Product Details</th>
                                            <th>Category</th>
                                            <th>Total Stock</th>
                                            <th>Variants</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($groceries as $key => $grocery)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>

                                                <!-- Image -->
                                                <td>
                                                    @php
                                                        // Using PHP 8 null-safe operator for cleaner code
                                                        $image = $grocery->variants->first()?->images->first()?->image;
                                                    @endphp

                                                    @if ($image)
                                                        <img src="{{ url('storage-file/' . $image) }}"
                                                             alt="{{ $grocery->product_name }}"
                                                             width="50" height="50"
                                                             class="rounded shadow-sm"
                                                             style="object-fit: cover;">
                                                    @else
                                                        <span class="badge bg-light text-muted">No Image</span>
                                                    @endif
                                                </td>

                                                <!-- Product Details -->
                                                <td>
                                                    <div class="fw-bold text-dark">{{ $grocery->product_name }}</div>
                                                    <small class="text-muted">
                                                        Min: <span class="text-dark">{{ $grocery->min_qty }}</span> |
                                                        Max: <span class="text-dark">{{ $grocery->max_qty }}</span>
                                                    </small>
                                                </td>

                                                <!-- Category -->
                                                <td>
                                                    <div>{{ $grocery->category->category ?? 'N/A' }}</div>
                                                    <small class="text-muted">
                                                        {{ $grocery->subcategory->sub_category ?? '-' }}
                                                    </small>
                                                </td>

                                                <!-- Stock -->
                                                <td>
                                                    <span class="fw-semibold">
                                                        {{ $grocery->variants->sum('stock') }}
                                                    </span>
                                                </td>

                                                <!-- Variants Count -->
                                                <td>
                                                    <span class="badge bg-info-subtle text-info border border-info-subtle">
                                                        {{ $grocery->variants->count() }} Variants
                                                    </span>
                                                </td>

                                                <!-- Action -->
                                                <td class="text-center">
                                                    <div class="d-flex gap-2 justify-content-center">
                                                        <button type="button" class="btn btn-sm btn-info text-white px-3" data-bs-toggle="modal" data-bs-target="#viewModal{{ $grocery->id }}">
                                                            <i class="fa fa-eye me-1"></i> View
                                                        </button>
                                                        <a href="{{ route('products.edit', $grocery->id) }}" class="btn btn-sm btn-primary px-3">
                                                            <i class="fa fa-edit me-1"></i> Edit
                                                        </a>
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

@foreach ($groceries as $grocery)
<!-- View Product Modal -->
<div class="modal fade" id="viewModal{{ $grocery->id }}" tabindex="-1" aria-labelledby="viewModalLabel{{ $grocery->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewModalLabel{{ $grocery->id }}">Product Details: {{ $grocery->product_name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-5 text-center">
                        @php
                            $image = $grocery->variants->first()?->images->first()?->image;
                        @endphp
                        @if ($image)
                            <img src="{{ url('storage-file/' . $image) }}" alt="{{ $grocery->product_name }}" class="img-fluid rounded shadow-sm mb-3" style="max-height: 250px; object-fit: contain;">
                        @else
                            <div class="bg-light d-flex justify-content-center align-items-center rounded mb-3" style="height: 250px;">
                                <span class="text-muted">No Image Available</span>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-7">
                        <table class="table table-sm table-borderless">
                            <tbody>
                                <tr>
                                    <th width="30%">Category:</th>
                                    <td>{{ $grocery->category->category ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Subcategory:</th>
                                    <td>{{ $grocery->subcategory->sub_category ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Min. Qty:</th>
                                    <td>{{ $grocery->min_qty }}</td>
                                </tr>
                                <tr>
                                    <th>Max. Qty:</th>
                                    <td>{{ $grocery->max_qty }}</td>
                                </tr>
                                <tr>
                                    <th>Description:</th>
                                    <td>{!! $grocery->description ?? 'No description provided.' !!}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <h6 class="mt-4 fw-bold border-bottom pb-2">Product Variants</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Unit/Qty</th>
                                <th>MRP</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($grocery->variants as $vKey => $variant)
                            <tr>
                                <td>{{ $vKey + 1 }}</td>
                                <td>{{ $variant->quantity }} {{ $variant->unit }}</td>
                                <td>₹{{ $variant->mrp }}</td>
                                <td>₹{{ $variant->price }}</td>
                                <td>{{ $variant->stock }}</td>
                                <td>
                                    <span class="badge {{ $variant->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                        {{ $variant->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection
