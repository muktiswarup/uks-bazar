@extends('admin.layouts.app')

@section('content')
    <div class="app-content-wrapper pt-13 pb-13">
        <div class="container">
            <!-- Header Start -->
            <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
                <div>
                    <h2 class="fw-semibold fs-7">Product Inventory</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">All Products</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- Header End -->

            <!-- Table Start -->
            <div class="page-content">
                <div class="row">
                    <div class="col-12">
                        <div class="pure-card rounded-custom card-bg shadow-custom">
                            <div class="pure-card-header d-flex flex-wrap align-items-center justify-content-between gap-7">
                                <h3 class="pure-card-title d-flex align-items-center gap-2 m-0">
                                    <span class="text-primary d-flex align-items-center"><i class="fa fa-box"></i></span>
                                    All Products
                                </h3>
                            </div>

                            <div class="pure-card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle w-100" id="data-table">
                                        <thead>
                                            <tr>
                                                <th><input type="checkbox" class="form-check-input select-all"></th>
                                                <th>#</th>
                                                <th>Product</th>
                                                <th>Category</th>
                                                <th>Stock</th>
                                                <th>Delivery (₹)</th>
                                                <th>Profit (₹)</th>
                                                <th>Vendor</th>
                                                <th>Variants</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($groceries as $key => $grocery)
                                                {{-- Added conditional class here --}}
                                                <tr class="{{ $grocery->admin_profit_percent > 0 ? 'table-success' : '' }}">
                                                    <td>
                                                        <input type="checkbox" class="form-check-input row-checkbox"
                                                            value="{{ $grocery->id }}">
                                                    </td>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td class="fw-bold text-dark">{{ $grocery->product_name }}</td>
                                                    <td>{{ $grocery->category->category ?? '-' }}</td>
                                                    <td>{{ $grocery->variants->sum('stock') ?? 0 }}</td>

                                                    <!-- Delivery Charge Form -->
                                                    <td>
                                                        <form action="{{ route('grocery.updateDelivery', $grocery->id) }}"
                                                            method="POST" class="d-flex align-items-center gap-1">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="number" name="delivery_charge"
                                                                value="{{ $grocery->delivery_charge }}"
                                                                class="form-control form-control-sm" style="width:100px;">
                                                            <button type="submit" class="btn btn-sm btn-success px-2"
                                                                title="Update">
                                                                <i class="fa fa-check"></i>
                                                            </button>
                                                        </form>
                                                    </td>

                                                    <!-- Profit Percent Form -->
                                                    <td>
                                                        <form action="{{ route('grocery.updateProfit', $grocery->id) }}"
                                                            method="POST" class="d-flex align-items-center gap-1">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="number" name="admin_profit_percent"
                                                                value="{{ $grocery->admin_profit_percent }}"
                                                                class="form-control form-control-sm" style="width:100px;">
                                                            <button type="submit" class="btn btn-sm btn-success px-2"
                                                                title="Update">
                                                                <i class="fa fa-check"></i>
                                                            </button>
                                                        </form>
                                                    </td>

                                                    <td>{{ $grocery->vendor->name ?? '-' }}</td>
                                                    <td>
                                                        <span class="badge bg-light text-dark border">
                                                            {{ $grocery->variants->count() }} Variants
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex gap-2">
                                                            <a href="{{ route('grocery.show', $grocery->id) }}"
                                                                class="btn btn-sm btn-info text-white">
                                                                <i class="fa fa-eye me-1"></i> View
                                                            </a>

                                                            <a href="{{ route('grocery.ratings', $grocery->id) }}"
                                                                class="btn btn-sm btn-warning text-white">
                                                                <i class="fa fa-star me-1"></i> Reviews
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
            <!-- Table End -->
        </div>
    </div>
@endsection
