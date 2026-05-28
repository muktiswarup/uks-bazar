@extends('admin.layouts.app')
@section('content')
<div class="app-content-wrapper pt-13 pb-13">
    <div class="container">
        <!-- breadcrumb Start -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">All Vendors</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Vendor List</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- breadcrumb end -->

        <!-- Table -->
        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="pure-card rounded-custom card-bg shadow-custom">
                        <div class="pure-card-header d-flex flex-wrap align-items-center justify-content-between gap-7">
                            <h3 class="pure-card-title d-flex align-items-center gap-2 m-0">
                                <span class="text-primary d-flex align-items-center">
                                    <i class="fa fa-store"></i>
                                </span>
                                {{ $category }} Vendor List
                            </h3>
                        </div>

                        <div class="pure-card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="data-table">
                                    <thead>
                                        <tr>
                                            <th><input type="checkbox" class="form-check-input select-all"></th>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Shop</th>
                                            <th>Mobile</th>
                                            <th>Category</th>
                                            <th>GST</th>
                                            <th>Aadhar</th>
                                            <th>PAN</th>
                                            <th>Products</th>
                                            <th>Driver Assign</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($vendors as $key => $vendor)
                                        <tr>
                                            <td>
                                                <input type="checkbox" class="form-check-input row-checkbox" value="{{ $vendor->id }}">
                                            </td>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $vendor->name }}</td>
                                            <td>{{ $vendor->shop }}</td>
                                            <td>{{ $vendor->contact }}</td>
                                            <td>{{ $vendor->category }}</td>
                                            <td>{{ $vendor->gst ?? '-' }}</td>
                                            <td>
                                                @if($vendor->aadhar_image)
                                                <img src="{{ url('storage-file/'.$vendor->aadhar_image) }}" width="60" style="border-radius:8px;"> @else
                                                -
                                                @endif
                                            </td>
                                            <td>
                                                @if($vendor->pan_image)
                                                <img src="{{ url('storage-file/'.$vendor->pan_image) }}" width="60" style="border-radius:8px;"> @else
                                                -
                                                @endif
                                            </td>
                                            <td>
                                                <div style="max-width: 250px; max-height: 80px; overflow-y: auto; font-size: 11px;">
                                                    @if($category == 'Grocery')
                                                    {{ $vendor->groceries->pluck('product_name')->implode(', ') }}
                                                    @if($vendor->groceries_count == 0) <span class="text-muted italic">No products</span> @endif
                                                    @else
                                                    {{ $vendor->foodItems->pluck('name')->implode(', ') }}
                                                    @if($vendor->food_items_count == 0) <span class="text-muted italic">No items</span> @endif
                                                    @endif
                                                </div>
                                                <span class="badge bg-light text-dark border mt-1">{{ ($category == 'Grocery' ? $vendor->groceries_count : $vendor->food_items_count) }} total</span>
                                            </td>
                                            <td>
                                                <form action="{{ route('vendors.toggleAssignmentPermission', $vendor->id) }}" method="POST" class="m-0">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn btn-sm {{ $vendor->can_assign_driver ? 'btn-primary' : 'btn-outline-primary' }}">
                                                        {{ $vendor->can_assign_driver ? 'Allowed' : 'Not Allowed' }}
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="no-wrap">
                                                <div class="d-flex align-items-center gap-2">
                                                    <a href="{{ route('vendors.show', ['type' => strtolower($category), 'id' => $vendor->id]) }}" class="btn btn-sm btn-info">
                                                        View
                                                    </a>
                                                    <form action="{{ route('vendors.changeStatus', $vendor->id) }}" method="POST" class="status-form m-0">
                                                        @csrf
                                                        @method('PUT')
                                                        @if($vendor->status == 1)
                                                        <button type="submit" class="btn btn-sm btn-success">Active</button>
                                                        @else
                                                        <button type="submit" class="btn btn-sm btn-danger">Inactive</button>
                                                        @endif
                                                    </form>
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