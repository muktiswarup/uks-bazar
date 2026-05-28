@extends('vendor.layouts.app')
@section('content')

<div class="app-content-wrapper pt-13 pb-13">
    <div class="container">
        <!-- Breadcrumb Start -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">
                    Order Details: #{{ $order->order_no }}
                </h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('vendor.dashboard') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('vendor.orders.index') }}">All Orders</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Order Details
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-3">
                <a href="{{ route('vendor.orders.index') }}" class="btn btn-outline-primary btn-sm rounded-custom">
                    <i class="fa fa-arrow-left me-1"></i> Back to Orders
                </a>
            </div>
        </div>
        <!-- Breadcrumb End -->

        <div class="row">
            <!-- Left Side: Order Items -->
            <div class="col-lg-8">
                <div class="pure-card rounded-custom card-bg shadow-custom mb-7">
                    <div class="pure-card-header d-flex align-items-center justify-content-between">
                        <h3 class="pure-card-title m-0">Order Items (for your shop)</h3>
                        <span class="badge bg-{{ $order->order_status == 'delivered' ? 'success' : ($order->order_status == 'cancelled' ? 'danger' : 'primary') }} text-uppercase">
                            {{ str_replace('_', ' ', $order->order_status) }}
                        </span>
                    </div>
                    <div class="pure-card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th class="text-end">Price</th>
                                        <th class="text-end text-danger">Profit (Admin)</th>
                                        <th class="text-end text-primary">Your Earning</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php 
                                        $totalVendorEarning = 0;
                                        $totalAdminProfit = 0;
                                    @endphp
                                    @foreach($order->items as $item)
                                        @php 
                                            $itemSubtotal = (float)$item->price * $item->quantity;
                                            $itemProfit = (float)($item->profit_amount ?? 0);
                                            $itemNet = $itemSubtotal - $itemProfit;
                                            
                                            $totalVendorEarning += $itemNet;
                                            $totalAdminProfit += $itemProfit;
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div>
                                                        <span class="fw-medium d-block">{{ $item->grocery->product_name ?? ($item->foodItem->name ?? ($item->foodAddon->name ?? 'N/A')) }}</span>
                                                        @if($item->is_free_item)
                                                            <span class="badge bg-success-soft text-success border border-success small" style="font-size: 10px;">FREE GIFT - OFFER</span>
                                                        @endif
                                                    </div>
                                                    @if($item->variant)
                                                        <span class="badge bg-light text-dark small">{{ $item->variant->variant_name }}</span>
                                                    @elseif($item->foodVariant)
                                                        <span class="badge bg-light text-dark small">{{ $item->foodVariant->variant_name }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>{{ $item->quantity }}</td>
                                            <td class="text-end">
                                                ₹{{ number_format($item->variant?->price ?? $item->price, 2) }}
                                            </td>
                                            <td class="text-end {{ $item->is_free_item ? 'text-success' : 'text-danger' }}">
                                                {{ $item->is_free_item ? '+' : '-' }}₹{{ number_format(abs($itemProfit), 2) }}
                                                <br><small class="text-muted" style="font-size: 10px;">{{ $item->is_free_item ? '(Paid by Admin)' : '(Admin Profit)' }}</small>
                                            </td>
                                            <td class="text-end fw-bold text-primary">₹{{ number_format($itemNet, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="4" class="text-end fw-semibold">Your Total Earnings:</td>
                                        <td class="text-end fw-bold fs-5 text-primary">₹{{ number_format($totalVendorEarning, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Update Status Card -->
                <div class="pure-card rounded-custom card-bg shadow-custom">
                    <div class="pure-card-header">
                        <h3 class="pure-card-title m-0">Order Actions</h3>
                    </div>
                    <div class="pure-card-body">
                        <div class="row g-4">
                            @if($vendor->can_assign_driver)
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Order Status</label>
                                <form action="{{ route('vendor.orders.status.update', $order->id) }}" method="POST">
                                    @csrf
                                    <div class="input-group">
                                        <select name="status" class="form-select">
                                            <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="confirmed" {{ $order->order_status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                            <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                                            <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                            <option value="out_for_delivery" {{ $order->order_status == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                                            <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                            <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                        <button type="submit" class="btn btn-primary">Update Status</button>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Assign Driver</label>
                                <form action="{{ route('vendor.orders.assign', $order->id) }}" method="POST">
                                    @csrf
                                    <div class="input-group">
                                        <select name="driver_id" class="form-select">
                                            <option value="">Select Driver</option>
                                            @foreach(\App\Models\Driver::where('status', 1)->get() as $driver)
                                                <option value="{{ $driver->id }}" {{ $order->driver_id == $driver->id ? 'selected' : '' }}>
                                                    {{ $driver->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-dark">Assign</button>
                                    </div>
                                </form>
                            </div>
                            @else
                            <div class="col-12">
                                <p class="text-muted mb-0">Order actions are managed by admin.</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Info Cards -->
            <div class="col-lg-4">
                <!-- Customer Info -->
                <div class="pure-card rounded-custom card-bg shadow-custom mb-7">
                    <div class="pure-card-header">
                        <h3 class="pure-card-title m-0">Customer Information</h3>
                    </div>
                    <div class="pure-card-body">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="avatar-lg bg-primary-soft text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fa fa-user fs-4"></i>
                            </div>
                            <div>
                                <h4 class="fs-6 fw-bold mb-0">{{ $order->customer->name ?? 'Guest User' }}</h4>
                                <span class="text-muted small">Customer ID: #{{ $order->customer_id }}</span>
                            </div>
                        </div>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2 d-flex gap-2">
                                <i class="fa fa-envelope text-muted" style="width: 20px;"></i>
                                <span>{{ $order->customer->email ?? 'N/A' }}</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="fa fa-phone text-muted" style="width: 20px;"></i>
                                <span>{{ $order->customer->contact ?? 'N/A' }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="pure-card rounded-custom card-bg shadow-custom mb-7">
                    <div class="pure-card-header">
                        <h3 class="pure-card-title m-0">Shipping Address</h3>
                    </div>
                    <div class="pure-card-body">
                        @if($order->address)
                            <h4 class="fs-6 fw-bold mb-2">{{ $order->address->full_name }}</h4>
                            <p class="mb-2 text-muted">
                                {{ $order->address->street_address }},<br>
                                {{ $order->address->city }}, {{ $order->address->state }} - {{ $order->address->zip_code }}
                            </p>
                            <div class="d-flex gap-2 align-items-center">
                                <i class="fa fa-phone-alt text-muted"></i>
                                <span class="fw-medium">{{ $order->address->phone }}</span>
                            </div>
                        @else
                            <p class="mb-0 text-danger small">Address details missing.</p>
                        @endif
                    </div>
                </div>

                <!-- Payment Info -->
                <div class="pure-card rounded-custom card-bg shadow-custom">
                    <div class="pure-card-header">
                        <h3 class="pure-card-title m-0">Payment Summary</h3>
                    </div>
                    <div class="pure-card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Payment Method:</span>
                            <span class="fw-bold text-uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Payment Status:</span>
                            <span class="badge bg-{{ ($order->payment->payment_status ?? '') == 'completed' ? 'success' : 'warning' }}">
                                {{ strtoupper($order->payment->payment_status ?? 'PENDING') }}
                            </span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">Order Grand Total:</span>
                            <span class="fw-bold text-primary fs-5">₹{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                        <p class="text-muted small mt-2">* This total represents the full amount paid by the customer, including delivery charges for the whole order.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
