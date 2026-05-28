@extends('vendor.layouts.app')
@section('content')

<div class="app-content-wrapper pt-13 pb-13">
    <div class="container">
        <!-- Breadcrumb Start -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">
                    Completed Orders
                </h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('vendor.dashboard') }}">
                                Home
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('vendor.orders.index') }}">
                                All Orders
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            Completed Orders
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
                                <span class="text-success d-flex align-items-center">
                                    <i class="fa fa-check-circle"></i>
                                </span>
                                Completed Orders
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
                                            <th>Earnings</th>
                                            <th>Status</th>
                                            <th>Delivery By</th>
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

                                                <td class="fw-bold text-success">
                                                    @php
                                                        $vendorNetTotal = $order->items->sum(function($item) {
                                                            return (float)$item->total_price - (float)($item->profit_amount ?? 0);
                                                        });
                                                    @endphp
                                                    ₹{{ number_format($vendorNetTotal, 2) }}
                                                </td>

                                                <td>
                                                    <span class="badge bg-success text-capitalize">{{ str_replace('_', ' ', $order->order_status) }}</span>
                                                </td>

                                                <td>
                                                    @if($order->driver)
                                                        <div class="d-flex align-items-center gap-2">
                                                            <div class="avatar-xs">
                                                                <span class="avatar-title rounded-circle bg-info-subtle text-info">
                                                                    {{ substr($order->driver->name, 0, 1) }}
                                                                </span>
                                                            </div>
                                                            <span>{{ $order->driver->name }}</span>
                                                        </div>
                                                    @else
                                                        <span class="text-muted">N/A</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center text-muted py-5">
                                                    <div class="mb-3">
                                                        <i class="fa fa-clipboard-check fs-1"></i>
                                                    </div>
                                                    No completed orders yet.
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
@endsection
