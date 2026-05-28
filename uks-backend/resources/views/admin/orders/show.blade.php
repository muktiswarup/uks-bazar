@extends('admin.layouts.app')
@section('content')

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="page-header d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="page-title">Order Details: #{{ $order->order_no }}</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('orders.index', ['type' => $order->type ?? 'ecommerce']) }}">Orders</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </nav>
            </div>
            <a href="{{ route('orders.index', ['type' => $order->type ?? 'ecommerce']) }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa fa-arrow-left"></i> Back to List
            </a>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <!-- Order Items -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Order Items & Payout Breakdown</h6>
                        <span class="badge badge-{{ $order->order_status == 'delivered' ? 'success' : 'primary' }}">
                            {{ strtoupper($order->order_status) }}
                        </span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Item / Vendor</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-right">Price (Cust)</th>
                                        <th class="text-right">Admin Share</th>
                                        <th class="text-right">Vendor Payout</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                    @php
                                    $itemProfit = (float)($item->profit_amount ?? 0);
                                    $vendorShare = ($item->price * $item->quantity) - $itemProfit;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-3 shrink-0">
                                                    @php
                                                    $imageUrl = asset('assets/image/default-product.png');

                                                    if ($order->type === 'ecommerce') {

                                                    if ($item->variant && $item->variant->images && $item->variant->images->count() > 0) {

                                                    $imageUrl = url('storage-file/' . $item->variant->images->first()->image);

                                                    } elseif ($item->grocery && isset($item->grocery->image) && $item->grocery->image) {

                                                    $imageUrl = url('storage-file/' . $item->grocery->image);
                                                    }

                                                    } else {

                                                    if ($item->foodVariant && $item->foodVariant->firstImage) {

                                                    $imageUrl = url('storage-file/' . $item->foodVariant->firstImage->image);

                                                    } elseif ($item->foodAddon && isset($item->foodAddon->image) && $item->foodAddon->image) {

                                                    $imageUrl = url('storage-file/' . $item->foodAddon->image);

                                                    } elseif ($item->foodItem && isset($item->foodItem->image) && $item->foodItem->image) {

                                                    $imageUrl = url('storage-file/' . $item->foodItem->image);
                                                    }
                                                    }
                                                    @endphp
                                                    <img src="{{ $imageUrl }}" alt="Item Image" class="img-thumbnail rounded" style="width: 60px; height: 60px; min-width: 60px; object-fit: cover;">
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <span class="font-weight-bold">{{ $item->grocery->product_name ?? ($item->foodItem->name ?? ($item->foodAddon->name ?? 'N/A')) }}</span>
                                                    <small class="text-muted mt-1">
                                                        <strong>Vendor:</strong> {{ $item->vendor->shop_name ?? 'N/A' }}
                                                    </small>
                                                    @if($item->vendor)
                                                    <small class="text-muted">
                                                        <i class="fa fa-phone"></i> {{ $item->vendor->phone ?? 'N/A' }}
                                                    </small>
                                                    <small class="text-muted text-truncate" style="max-width: 200px;" title="{{ $item->vendor->address }}">
                                                        <i class="fa fa-map-marker"></i> {{ $item->vendor->address ?? 'N/A' }}
                                                    </small>
                                                    @endif

                                                    @if($item->is_free_item)
                                                    <span class="badge badge-success mt-1" style="width: fit-content; font-size: 10px;">FREE GIFT</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-right">
                                            ₹{{ number_format($item->variant?->price ?? $item->price, 2) }}
                                        </td>
                                        <td class="text-right {{ $itemProfit < 0 ? 'text-danger' : 'text-success' }}">
                                            ₹{{ number_format($itemProfit, 2) }}
                                            @if($item->is_free_item)
                                            <br><small class="text-muted" style="font-size: 10px;">(Free Gift Cost)</small>
                                            @endif
                                        </td>
                                        <td class="text-right font-weight-bold">
                                            ₹{{ number_format($vendorShare, 2) }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Assignment/Status Logic -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Order Actions</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <form action="{{ route('orders.status.update', $order->id) }}" method="POST">
                                    @csrf
                                    <label class="form-label">Update Status</label>
                                    <div class="input-group">
                                        <select name="status" class="form-control">
                                            @foreach(['pending', 'confirmed', 'processing', 'shipped', 'out_for_delivery', 'delivered', 'cancelled'] as $st)
                                            <option value="{{ $st }}" {{ $order->order_status == $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                                            @endforeach
                                        </select>
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="submit">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Driver Cancellations -->
                @php
                $cancelledDeliveries = $order->itemDeliveries()->with(['orderItem.grocery', 'orderItem.foodItem', 'driver'])->where('status', 'cancelled')->get();
                @endphp
                @if($cancelledDeliveries->count() > 0)
                <div class="card shadow-sm mb-4 border-left-danger">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 font-weight-bold text-danger"><i class="fa fa-exclamation-triangle"></i> Driver Cancellations</h6>
                    </div>
                    <div class="card-body">
                        @foreach($cancelledDeliveries as $cd)
                        <div class="mb-4 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <p class="mb-1"><strong>Item:</strong> {{ $cd->orderItem->grocery->product_name ?? ($cd->orderItem->foodItem->name ?? 'Product') }}</p>
                            <p class="mb-1"><strong>Driver:</strong> {{ $cd->driver->name ?? 'N/A' }}</p>
                            <p class="mb-1"><strong>Reason:</strong> <span class="text-danger">{{ $cd->cancel_reason }}</span></p>

                            @php
                            $cancelImages = is_string($cd->cancel_images) ? json_decode($cd->cancel_images, true) : $cd->cancel_images;
                            @endphp
                            @if($cancelImages && is_array($cancelImages) && count($cancelImages) > 0)
                            <div class="mt-2">
                                <strong>Evidence Images:</strong><br>
                                <div class="d-flex flex-wrap mt-1" style="gap: 10px;">
                                    @foreach($cancelImages as $img)
                                    <a href="{{ url('storage-file/' . $img) }}" target="_blank">
                                        <img src="{{ url('storage-file/' . $img) }}" alt="Cancel Evidence" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            @if($cd->cancel_video)
                            <div class="mt-2">
                                <strong>Evidence Video:</strong><br>
                                <video width="250" controls class="mt-1 border rounded shadow-sm">
                                    <source src="{{ asset('storage/' . $cd->cancel_video) }}" type="video/mp4">
                                    Your browser does not support HTML video.
                                </video>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <div class="col-lg-4">
                <!-- Customer Details -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Customer Details</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><strong>Name:</strong> {{ $order->customer->name ?? 'Guest' }}</p>
                        <p class="mb-1"><strong>Phone:</strong> {{ $order->customer->contact ?? 'N/A' }}</p>
                        <hr>
                        <p class="mb-0"><strong>Address:</strong><br>
                            {{ $order->address->street_address ?? '' }},<br>
                            {{ $order->address->city ?? '' }}, {{ $order->address->state ?? '' }}
                        </p>
                    </div>
                </div>

                <!-- Financial Summary -->
                <div class="card shadow-sm mb-4 border-left-primary">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Order Summary</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Sub Total:</span>
                            <span>₹{{ number_format($order->sub_total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-danger">
                            <span>Platform Offer Cost:</span>
                            @php
                            $offerCost = $order->items->where('is_free_item', 1)->sum(function($i){
                            return abs($i->profit_amount);
                            });
                            @endphp
                            <span>-₹{{ number_format($offerCost, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Delivery Charge:</span>
                            <span>+₹{{ number_format($order->delivery_charge, 2) }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between font-weight-bold text-primary fs-5">
                            <span>Total (Cust Paid):</span>
                            <span>₹{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                        <small class="text-muted mt-2 d-block">* Subtotal only includes paid items. Platform cost represents payouts for free gifts.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection