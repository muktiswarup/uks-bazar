@extends('driver.layouts.app')

@section('content')
<div class="orders-section py-2">
    <!-- Header & Tabs -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold mb-1 tracking-tight">Order History</h3>
            <p class="text-muted small mb-0">Record of your past tasks.</p>
        </div>
        <div class="premium-tab-container">
            <ul class="nav nav-pills" id="historyTabs">
                <li class="nav-item">
                    <a class="nav-link {{ $type === 'ecommerce' ? 'active' : '' }} rounded-pill fw-bold" 
                       href="{{ route('driver.orders', ['type' => 'ecommerce']) }}">Ecommerce</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $type === 'food' ? 'active' : '' }} rounded-pill fw-bold" 
                       href="{{ route('driver.orders', ['type' => 'food']) }}">Food</a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Orders List -->
    <div class="orders-container">
        @forelse($pastOrders as $delivery)
            <div class="card border-0 rounded-4 premium-card mb-3 overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="fa fa-box text-secondary"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0" style="font-size: 0.9rem;">#{{ $delivery->order->order_no }}</h6>
                                <p class="text-muted mb-0" style="font-size: 0.75rem;">{{ $delivery->delivered_at ? $delivery->delivered_at->format('d M, Y h:i A') : $delivery->created_at->format('d M, Y') }}</p>
                            </div>
                        </div>
                        <div class="text-end">
                            <h6 class="fw-bold text-success mb-0">₹{{ number_format($delivery->delivery_fee, 2) }}</h6>
                            <span class="badge {{ $delivery->status == 'delivered' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-2 py-1 rounded-pill mt-1" style="font-size: 0.6rem; text-transform: uppercase;">
                                {{ $delivery->status }}
                            </span>
                        </div>
                    </div>

                    <div class="border-top border-light pt-3 mt-2">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fa fa-store text-muted" style="font-size: 0.8rem;"></i>
                            <span class="text-dark fw-medium" style="font-size: 0.8rem;">{{ $delivery->vendor->shop_name ?? 'Vendor' }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa fa-shopping-bag text-muted" style="font-size: 0.8rem;"></i>
                            <span class="text-muted text-truncate" style="font-size: 0.8rem;">
                                {{ $delivery->orderItem?->grocery?->product_name ?? 
                                   ($delivery->orderItem?->foodItem?->name ?? 
                                   ($delivery->orderItem?->foodAddon?->name ?? 'Product')) }} 
                                ({{ $delivery->orderItem->quantity }} qty)
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-cart-2130356-1800917.png" height="120" class="mb-3 opacity-50">
                <h6 class="fw-bold text-dark">No orders found</h6>
                <p class="text-muted small">Your completed delivery tasks will appear here.</p>
            </div>
        @endforelse

        <div class="mt-4 pb-4">
            {{ $pastOrders->links() }}
        </div>
    </div>
</div>

@push('styles')
<style>
.premium-card {
    background-color: #ffffff;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
    border: 1px solid rgba(0, 0, 0, 0.04) !important;
}
.premium-tab-container {
    background: #f1f5f9;
    padding: 4px;
    border-radius: 50px;
    display: inline-flex;
}
.premium-tab-container .nav-pills .nav-link {
    color: #64748b;
    padding: 6px 15px;
    font-size: 0.7rem;
    transition: all 0.3s ease;
}
.premium-tab-container .nav-pills .nav-link.active {
    background-color: #ffffff;
    color: #1e293b;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}
.bg-success-subtle { background-color: #dcfce7 !important; }
.text-success { color: #16a34a !important; }
.bg-danger-subtle { background-color: #fee2e2 !important; }
.text-danger { color: #dc2626 !important; }
</style>
@endpush
@endsection
