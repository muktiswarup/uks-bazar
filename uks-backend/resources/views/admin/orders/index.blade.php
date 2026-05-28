@extends('admin.layouts.app')
@section('content')

<div class="app-content-wrapper pt-13 pb-13">
    <div class="container">
        <!-- breadcrumb Start -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">
                    Orders
                </h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">
                                Home
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            All {{ ucfirst($type == 'ecommerce' ? 'Product' : 'Food') }} Orders
                        </li>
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
                        <div class="pure-card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <h3 class="pure-card-title d-flex align-items-center gap-2 m-0">
                                <span class="text-primary d-flex align-items-center">
                                    <i class="fa fa-shopping-cart"></i>
                                </span>
                                All {{ ucfirst($type == 'ecommerce' ? 'Product' : 'Food') }} Orders
                            </h3>
                            
                            <!-- Search Filter -->
                            <form action="{{ route('orders.index', $type) }}" method="GET" class="d-flex align-items-center gap-2">
                                <div class="d-flex align-items-center gap-1 me-2">
                                    <span class="small text-muted fw-bold">Show:</span>
                                    <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 100px; height: 35px;">
                                        @foreach([10, 20, 50, 100] as $count)
                                            <option value="{{ $count }}" {{ ($perPage ?? 10) == $count ? 'selected' : '' }}>{{ $count }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="input-group input-group-sm" style="width: 250px;">
                                    <input type="text" name="search" class="form-control" placeholder="Order No or Customer..." value="{{ $search ?? '' }}">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>
                                @if($search)
                                    <a href="{{ route('orders.index', $type) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="fa fa-times"></i>
                                    </a>
                                @endif
                            </form>
                        </div>

                        <div class="pure-card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 60px;">#</th>
                                            <th style="width: 140px;">Order No</th>
                                            <th style="min-width: 180px;">Customer</th>
                                            <th style="width: 110px;">Total</th>
                                            <th style="width: 90px;">Pay</th>
                                            <th style="width: 120px;">Date</th>
                                            <th style="width: 200px;">Order Status</th>
                                            <th style="min-width: 220px;">Driver Assignment</th>
                                            <th style="width: 90px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($orders as $key => $order)
                                        <tr>
                                            <td>{{ $orders->firstItem() + $key }}</td>
                                            <td class="fw-bold">{{ $order->order_no }}</td>
                                            <td>{{ $order->customer->name ?? 'Unknown' }}</td>
                                            <td>₹{{ number_format($order->total_amount, 2) }}</td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $order->payment_method }}</span>
                                            </td>
                                            <td>{{ $order->created_at->format('d M, Y') }}</td>
                                            
                                            <!-- Status Update -->
                                            <td>
                                                <form action="{{ route('orders.status.update', $order->id) }}" method="POST">
                                                    @csrf
                                                    <select name="status" class="form-select border-primary text-primary fw-bold" style="min-width: 170px; height: 35px; font-size: 11px; padding: 0 10px;" onchange="this.form.submit()">
                                                        <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>PENDING</option>
                                                        <option value="confirmed" {{ $order->order_status == 'confirmed' ? 'selected' : '' }}>CONFIRMED</option>
                                                        <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>PROCESSING</option>
                                                        <option value="out_for_delivery" {{ $order->order_status == 'out_for_delivery' ? 'selected' : '' }}>OUT FOR DELIVERY</option>
                                                        <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>DELIVERED</option>
                                                        <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>CANCELLED</option>
                                                    </select>
                                                </form>
                                            </td>

                                            <!-- Assign Driver -->
                                            <td>
                                                <form action="{{ route('orders.assign', $order->id) }}" method="POST" class="d-flex gap-1">
                                                    @csrf
                                                    <select name="driver_id" class="form-select border-secondary" style="min-width: 150px; height: 35px; font-size: 11px; padding: 0 10px;">
                                                        <option value="">Select Driver</option>
                                                        @foreach($drivers as $driver)
                                                            <option value="{{ $driver->id }}" {{ $order->driver_id == $driver->id ? 'selected' : '' }}>
                                                                {{ $driver->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit" class="btn btn-primary px-2" style="height: 35px;" title="Save Assignment">
                                                        <i class="fa fa-check"></i>
                                                    </button>
                                                </form>
                                            </td>

                                            <!-- Action -->
                                            <td>
                                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-info w-100 fw-bold" style="font-size: 10px;">
                                                    <i class="fa fa-eye"></i> VIEW
                                                </a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted">No orders found.</td>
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
