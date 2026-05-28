@extends('vendor.layouts.app')
@section('content')

<div class="app-content-wrapper pt-13 pb-13">
    <div class="container">
        <!-- Breadcrumb Start -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">
                    Customer Orders
                </h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('vendor.dashboard') }}">
                                Home
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            All Orders
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Breadcrumb End -->

        <!-- Page Content -->
        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="pure-card rounded-custom card-bg shadow-custom">
                        <div class="pure-card-header d-flex flex-wrap align-items-center justify-content-between gap-7">
                            <h3 class="pure-card-title d-flex align-items-center gap-2 m-0">
                                <span class="text-primary d-flex align-items-center">
                                    <i class="fa fa-shopping-cart"></i>
                                </span>
                                All Orders
                            </h3>
                        </div>

                        <div class="pure-card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Order No</th>
                                            <th>Date</th>
                                            <th>Customer Name</th>
                                            <th>Delivery Address</th>
                                            <th>Your Items</th>
                                            <th>Status</th>
                                            @if($vendor->can_assign_driver)
                                                <th>Assign Driver</th>
                                            @endif
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($orders as $key => $order)
                                            <tr>
                                                <td>{{ $orders->firstItem() + $key }}</td>
                                                <td class="fw-bold">{{ $order->order_no }}</td>
                                                <td>{{ $order->created_at->format('d M, Y') }}</td>
                                                <td>{{ $order->customer->name ?? 'Unknown' }}</td>
                                                <td>
                                                    @if($order->address)
                                                        <div class="small">
                                                            <span class="fw-bold">{{ $order->address->full_name }}</span><br>
                                                            {{ $order->address->street_address }}, {{ $order->address->city }} ({{ $order->address->zip_code }})
                                                        </div>
                                                    @else
                                                        <span class="text-danger small">No Address</span>
                                                    @endif
                                                </td>
                                                
                                                <!-- Ordered Items specifically for this vendor -->
                                                <td>
                                                    <ul class="mb-0 ps-3">
                                                        @foreach($order->items as $item)
                                                            <li>
                                                                {{ $item->grocery->product_name ?? ($item->foodItem->name ?? ($item->foodAddon->name ?? 'Product')) }}
                                                                <span class="text-muted">(x{{ $item->quantity }})</span>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </td>

                                                <!-- Order Status Update -->
                                                <td>
                                                    @if($vendor->can_assign_driver)
                                                        <form action="{{ route('vendor.orders.status.update', $order->id) }}" method="POST" class="d-flex gap-1">
                                                            @csrf
                                                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                                <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                                <option value="confirmed" {{ $order->order_status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                                                <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                                                                <option value="out_for_delivery" {{ $order->order_status == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                                                                <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                                                <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                            </select>
                                                        </form>
                                                    @else
                                                        <span class="badge bg-{{ $order->order_status == 'delivered' ? 'success' : ($order->order_status == 'cancelled' ? 'danger' : 'primary') }} text-uppercase">
                                                            {{ str_replace('_', ' ', $order->order_status) }}
                                                        </span>
                                                    @endif
                                                </td>

                                                <!-- Assign Driver -->
                                                @if($vendor->can_assign_driver)
                                                <td>
                                                    <form action="{{ route('vendor.orders.assign', $order->id) }}" method="POST" class="d-flex gap-1">
                                                        @csrf
                                                        <select name="driver_id" class="form-select form-select-sm" style="min-width: 120px;">
                                                            <option value="">Select Driver</option>
                                                            @foreach($drivers as $driver)
                                                                <option value="{{ $driver->id }}" {{ $order->driver_id == $driver->id ? 'selected' : '' }}>
                                                                    {{ $driver->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <button type="submit" class="btn btn-sm btn-primary">
                                                            <i class="fa fa-save"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                                @endif
                                                <td>
                                                    <a href="{{ route('vendor.orders.show', $order->id) }}" class="btn btn-sm btn-info text-white">
                                                        <i class="fa fa-eye"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="{{ $vendor->can_assign_driver ? 9 : 8 }}" class="text-center text-muted py-4">
                                                    No orders found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Pagination Links -->
                            <div class="d-flex justify-content-end mt-4">
                                {{ $orders->links('pagination::bootstrap-5') }}
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@if (session('success'))
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div id="liveToast" class="toast show align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
          <div class="d-flex">
            <div class="toast-body">
              {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
        </div>
    </div>
@endif

@endsection
