@php
    $firstDelivery = $deliveries->first();
    $totalGroupFee = $deliveries->sum('delivery_fee');
    $order = $firstDelivery->order;
    $vendor = $firstDelivery->vendor;
    $status = $firstDelivery->status;

    // Distance-based Earning Calculation
    $item = $firstDelivery->orderItem;
    $type = $item && ($item->food_item_id || $item->food_addon_id) ? 'food' : 'product';
    $config = isset($payoutConfigs) ? ($payoutConfigs->where('category', $type)->first() ?? $payoutConfigs->first()) : null;

    $maxDistance = (float) ($deliveries->max('distance_km') ?? 0);
    $perKm = $config ? (float) $config->per_km_extra : 0;

    // Driver only gets paid as per KM
    $calculatedTotal = $maxDistance * $perKm;

    // Base variables preserved for potential UI visibility if needed, but set to 0 for driver credit
    $basePayout = 0; 
    $extraKm = $maxDistance;
    $extraPayout = $calculatedTotal;

    $displayEarning = $calculatedTotal > 0 ? $calculatedTotal : $totalGroupFee;

    $requiresMedia = false;
    foreach ($deliveries as $del) {
        if ($del->orderItem?->variant?->is_open_box == 1 || $del->orderItem?->grocery?->open_box_allowed == 1) {
            $requiresMedia = true;
            break;
        }
    }
@endphp
<div class="card border-0 rounded-4 premium-card mb-4 overflow-hidden">
    <div class="card-header bg-white border-0 py-3 px-3 d-flex justify-content-between align-items-center">
        <div class="badge bg-primary-subtle text-primary text-uppercase px-3 py-2 rounded-pill fw-bold"
            style="font-size: 0.70rem; letter-spacing: 0.5px;">
            {{ str_replace('_', ' ', $status) }}
        </div>
        <span class="text-muted fw-bold" style="font-size: 0.75rem;">#{{ $order?->order_no ?? 'N/A' }}</span>
    </div>

    <div class="card-body px-3 py-2 position-relative timeline-wrapper">
        <!-- Continuous Vertical Line -->
        <div class="timeline-line"></div>

        <!-- Pickup Info -->
        <div class="d-flex gap-3 mb-4 timeline-item">
            <div class="rounded-circle-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                style="width: 26px; height: 26px; font-size: 10px; font-weight: bold; margin-top: 2px;">
                A
            </div>
            <div>
                <p class="text-muted text-uppercase fw-bold mb-1 tracking-widest" style="font-size: 0.65rem;">
                    Pickup From</p>
                <h6 class="fw-bold mb-1 tracking-tight" style="font-size: 0.95rem;">
                    {{ $vendor?->shop_name ?? 'Vendor' }}</h6>
                <p class="text-muted mb-2 pe-3" style="font-size: 0.8rem; line-height: 1.3;">
                    {{ $vendor?->address ?? 'N/A' }}</p>
                <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($vendor?->address ?? '') }}"
                    target="_blank"
                    class="text-primary text-decoration-none fw-bold d-inline-flex align-items-center"
                    style="font-size: 0.75rem;">
                    <i class="fa fa-directions me-1"></i> Get Directions
                </a>
            </div>
        </div>

        <!-- Products List -->
        <div class="timeline-item mb-4" style="margin-left: 2px;">
            <div class="d-flex gap-3 mb-2">
                <div class="bg-white border text-secondary rounded d-flex align-items-center justify-content-center flex-shrink-0"
                    style="width: 22px; height: 22px; font-size: 10px; margin-top: 2px;">
                    <i class="fa fa-shopping-bag"></i>
                </div>
                <p class="text-muted text-uppercase fw-bold mb-0 tracking-widest" style="font-size: 0.65rem; margin-top: 5px;">
                    Items In Package ({{ $deliveries->count() }})
                </p>
            </div>

            @foreach($deliveries as $del)
                <div class="flex-grow-1 border-start-0 pe-2 mb-2" style="margin-left: 33px;">
                    <div class="info-box rounded-3 p-2">
                        <div class="d-flex align-items-start justify-content-between">
                            <div>
                                <p class="fw-bold mb-1 text-dark" style="font-size: 0.85rem;">
                                    {{ $del->orderItem?->grocery?->product_name ?? ($del->orderItem?->foodItem?->name ?? ($del->orderItem?->foodAddon?->name ?? 'Product')) }}
                                    @if($del->orderItem?->food_addon_id)
                                        <span class="badge bg-secondary-subtle text-secondary ms-1 fw-bold" style="font-size: 0.6rem;">ADDON</span>
                                    @endif
                                </p>
                                <p class="text-muted mb-0" style="font-size: 0.75rem;">Qty: <span class="fw-bold text-dark">{{ $del->orderItem?->quantity ?? 0 }}</span></p>
                            </div>
                        </div>
                        @if($del->orderItem?->variant?->is_open_box == 1 || $del->orderItem?->grocery?->open_box_allowed == 1)
                            <div class="mt-1">
                                <span class="badge bg-info-subtle text-info px-2 py-1 rounded" style="font-size: 0.6rem;">
                                    <i class="fa fa-box-open me-1"></i> Open Box
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
            <p class="text-muted mb-0 ms-5" style="font-size: 0.7rem;">
            Total Drive: <span class="fw-bold text-dark">{{ number_format($maxDistance, 1) }} KM</span>
        </p>
    </div>

    <!-- Delivery Info -->
    <div class="d-flex gap-3 timeline-item pb-2">
        <div class="rounded-circle-icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
            style="width: 26px; height: 26px; font-size: 10px; font-weight: bold; margin-top: 2px;">
            B
        </div>
        <div>
            <p class="text-muted text-uppercase fw-bold mb-1 tracking-widest" style="font-size: 0.65rem;">
                Deliver To</p>
            <h6 class="fw-bold mb-1 tracking-tight" style="font-size: 0.95rem;">
                {{ $order?->address?->full_name ?? 'Customer' }}</h6>
            <p class="text-muted mb-2 pe-3" style="font-size: 0.8rem; line-height: 1.3;">
                {{ $order?->address?->street_address ?? '' }},
                {{ $order?->address?->city ?? '' }}
            </p>
            <div class="d-flex gap-3 mt-3">
                <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode(($order?->address?->street_address ?? '') . ' ' . ($order?->address?->city ?? '')) }}"
                    target="_blank"
                    class="text-success text-decoration-none fw-bold d-inline-flex align-items-center"
                    style="font-size: 0.75rem;">
                    <i class="fa fa-directions me-1"></i> Directions
                </a>
                <a href="tel:{{ $order?->address?->phone ?? '' }}"
                    class="text-dark text-decoration-none fw-bold d-inline-flex align-items-center"
                    style="font-size: 0.75rem;">
                    <i class="fa fa-phone-alt me-1"></i> Call
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card-footer bg-white border-top border-gray-100 p-3">
    <div class="d-flex justify-content-between align-items-center w-100 mb-1">
        <span class="text-muted small fw-bold">Package Earnings</span>
        <span class="fw-bold text-success fs-5 tracking-tight">₹{{ number_format($displayEarning, 2) }}</span>
    </div>
    @if($config)
        <div class="text-muted mb-3 d-flex flex-wrap gap-2" style="font-size: 0.65rem;">
            <span class="bg-light px-2 py-0.5 rounded border border-gray-200">Rate: ₹{{ number_format($perKm, 2) }}/KM</span>
            <span class="bg-light px-2 py-0.5 rounded border border-gray-200">Total KM: {{ number_format($maxDistance, 1) }}</span>
        </div>
    @endif

    @if($status == 'assigned')
            <button onclick="updateDeliveryStatus({{ $firstDelivery->id }}, 'picked')"
                class="btn btn-dark w-100 rounded-3 py-3 fw-bold action-btn shadow-sm">
                <i class="fa fa-hand-holding-box me-2"></i> Pick Up Package
            </button>
        @elseif($status == 'picked' || $status == 'accepted' || $status == 'processing')
            <button onclick="updateDeliveryStatusWithLocation({{ $firstDelivery->id }}, 'out_for_delivery')"
                class="btn btn-primary w-100 rounded-3 py-3 fw-bold action-btn premium-shadow text-white">
                <i class="fa fa-motorcycle me-2"></i> Start Delivery
            </button>
        @elseif($status == 'out_for_delivery')
            <div class="d-grid gap-2">
                <button
                    onclick="handleCompleteDeliveryFlow({{ $firstDelivery->id }}, '{{ $order?->payment_method ?? 'cod' }}', '{{ $firstDelivery->payment_status }}', {{ $order?->total_amount ?? 0 }})"
                    class="btn btn-success rounded-3 py-3 fw-bold action-btn premium-shadow text-white">
                    <i class="fa fa-check-circle me-2"></i> Complete Delivery
                </button>
                @if($type !== 'food')
                    <button onclick="cancelDeliveryModal({{ $firstDelivery->id }}, {{ $requiresMedia ? 'true' : 'false' }})"
                        class="btn btn-light-danger text-danger btn-sm border-0 fw-bold mt-2 py-2 rounded-3 text-uppercase tracking-widest"
                        style="font-size: 0.7rem; background: #fef2f2;">
                        Cancel Package
                    </button>
                @endif
            </div>
        @endif
    </div>
</div>
