@extends('vendor.layouts.app')

@section('content')
    <div class="app-content-wrapper pt-13 pb-13">
        <div class="container">

            <!-- Breadcrumb Start -->
            <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
                <div>
                    <h2 class="fw-semibold fs-7">Food Menu Management</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('vendor.dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                All Food Items
                            </li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('food-items.create') }}" class="btn btn-primary shadow-sm px-4">
                        <i class="fa fa-plus me-1"></i> Add New Food
                    </a>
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
                                        <i class="fa fa-utensils"></i>
                                    </span>
                                    My Food List
                                </h3>
                            </div>

                            <div class="pure-card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle" id="data-table">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 50px;">#</th>
                                                <th>Image</th>
                                                <th>Food Details</th>
                                                <th>Menu Category</th>
                                                <th>Variants</th>
                                                <th>Base Price</th>
                                                <th>Admin Profit (₹)</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($foodItems as $key => $food)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>

                                                    <!-- Image -->
                                                    <td>
                                                        @php
                                                            // Taking the first image from the first variant
                                                            $image = $food->variants->first()?->images->first()?->image;
                                                        @endphp

                                                        @if ($image)
                                                            <img src="{{ url('storage-file/' . $image) }}"
                                                                alt="{{ $food->name }}" width="60" height="60"
                                                                class="rounded shadow-sm" style="object-fit: cover;">
                                                        @else
                                                            <span class="badge bg-light text-muted border">No Image</span>
                                                        @endif
                                                    </td>

                                                    <!-- Food Details -->
                                                    <td>
                                                        <div class="fw-bold text-dark fs-6">{{ $food->name }}</div>
                                                        <small class="text-muted">
                                                            Created: {{ $food->created_at->format('d M, Y') }}
                                                        </small>
                                                    </td>

                                                    <!-- Menu/Category -->
                                                    <td>
                                                        <span class="badge bg-soft-primary text-primary px-3">
                                                            {{ $food->menu->name ?? 'N/A' }}
                                                        </span>
                                                    </td>

                                                    <!-- Variants Count -->
                                                    <td>
                                                        <span
                                                            class="badge bg-info-subtle text-info border border-info-subtle px-2">
                                                            {{ $food->variants->count() }} Sizes/Units
                                                        </span>
                                                    </td>

                                                    <!-- Base Price (Min Price) -->
                                                    <td>
                                                        <div class="d-flex flex-column">
                                                            @php
                                                                $minVariant = $food->variants->sortBy('price')->first();
                                                            @endphp
                                                            @if($minVariant && $minVariant->mrp > $minVariant->price)
                                                                <small class="text-muted text-decoration-line-through" style="font-size: 0.7rem;">₹{{ $minVariant->mrp }}</small>
                                                            @endif
                                                            <span class="fw-bold text-dark">
                                                                ₹{{ $minVariant->price ?? 0 }}
                                                            </span>
                                                        </div>
                                                    </td>

                                                    <!-- Admin Profit (Read Only for Vendor) -->
                                                    <td>
                                                       <span class="fw-semibold text-muted">
                                                           ₹{{ number_format($food->admin_profit_percent, 2) }}
                                                       </span>
                                                    </td>

                                                    <!-- Action -->
                                                    <td class="text-center">
                                                        <div class="d-flex gap-2 justify-content-center">
                                                            <button type="button"
                                                                class="btn btn-sm btn-info text-white px-3"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#viewModal{{ $food->id }}">
                                                                <i class="fa fa-eye me-1"></i> View
                                                            </button>
                                                            <a href="{{ route('food-items.edit', $food->id) }}"
                                                                class="btn btn-sm btn-primary px-3">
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

    @foreach ($foodItems as $food)
        <!-- View Food Modal -->
        <div class="modal fade" id="viewModal{{ $food->id }}" tabindex="-1"
            aria-labelledby="viewModalLabel{{ $food->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title fw-bold" id="viewModalLabel{{ $food->id }}">{{ $food->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row">
                            <div class="col-md-5">
                                @php
                                    $image = $food->variants->first()?->images->first()?->image;
                                @endphp
                                @if ($image)
                                    <img src="{{ url('storage-file/' . $image) }}" alt="{{ $food->name }}"
                                        class="img-fluid rounded-3 shadow-sm mb-3"
                                        style="width: 100%; height: 250px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex justify-content-center align-items-center rounded-3 mb-3 border"
                                        style="height: 250px;">
                                        <span class="text-muted">No Image Available</span>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-7">
                                <table class="table table-sm table-borderless">
                                    <tbody>
                                        <tr>
                                            <th width="35%" class="text-muted">Category:</th>
                                            <td class="fw-bold">{{ $food->menu->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Order Limits:</th>
                                            <td>Min: {{ $food->min_qty }} | Max: {{ $food->max_qty }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Status:</th>
                                            <td>
                                                @if ($food->status)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-danger">Inactive</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th colspan="2" class="pt-3 text-muted">Description:</th>
                                        </tr>
                                        <tr>
                                            <td colspan="2">
                                                <div class="p-2 bg-light rounded" style="font-size: 0.9rem;">
                                                    {!! $food->description ?? 'No description provided.' !!}
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <h6 class="mt-4 fw-bold border-bottom pb-2 text-primary"><i class="fa fa-tags me-2"></i>Pricing &
                            Units</h6>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered table-sm align-middle text-center mt-2">
                                <thead class="table-light">
                                    <tr>
                                        <th>Unit/Size</th>
                                        <th>MRP</th>
                                        <th>Selling Price</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($food->variants as $variant)
                                        <tr>
                                            <td class="fw-bold">{{ $variant->unit }}</td>
                                            <td class="text-muted"><del>₹{{ $variant->mrp }}</del></td>
                                            <td class="text-dark fw-bold">₹{{ $variant->price }}</td>
                                            <td>
                                                @if ($variant->available == 1)
                                                    <span
                                                        class="badge bg-success-subtle text-success border border-success-subtle">Available</span>
                                                @else
                                                    <span
                                                        class="badge bg-danger-subtle text-danger border border-danger-subtle">Out of Stock</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
                        <a href="{{ route('food-items.edit', $food->id) }}" class="btn btn-primary px-4">Edit This
                            Item</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection
