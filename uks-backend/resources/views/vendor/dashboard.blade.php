@extends('vendor.layouts.app')
@section('content')
    <div class="app-content-wrapper pt-13 pb-13 px-5">
        <div class="container-fluid">
            <!-- Header -->
            <div class="page-header pb-7 d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold fs-7 mb-1">{{ $vendor->shop ?? 'Vendor' }} Dashboard</h2>
                    <p class="text-muted mb-0">Business analytics and performance overview</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-white shadow-sm rounded-pill px-4 fw-bold text-primary">
                        <i class="fa fa-cog me-1"></i> Settings
                    </button>
                </div>
            </div>

            <!-- Notification Window -->
            @if($notifications->count() > 0)
            <div class="row mb-5">
                <div class="col-12">
                    <div class="card shadow-custom border-0 rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold mb-0 text-primary">
                                <i class="fa fa-bell me-2"></i> Recent Updates
                            </h6>
                            <span class="badge bg-primary rounded-pill">{{ $notifications->count() }} New</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush overflow-auto" style="max-height: 200px;">
                                @foreach($notifications as $notif)
                                    <div class="list-group-item p-4 border-0 border-bottom">
                                        <div class="d-flex align-items-start gap-3">
                                            <div class="bg-{{ $notif['color'] }} bg-opacity-10 p-2 rounded-3 text-{{ $notif['color'] }}">
                                                <i class="fa {{ $notif['icon'] }} fs-5"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <h6 class="fw-bold mb-0 fz-14px">{{ $notif['title'] }}</h6>
                                                    <small class="text-muted fz-10px">{{ $notif['time'] }}</small>
                                                </div>
                                                <p class="text-muted mb-0 fz-12px">{{ $notif['message'] }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            
            <div class="page-content">
                <!-- KPI Section: 4 Consistent Cards -->
                <div class="row g-4 mb-5">
                    <!-- Wallet Balance -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card shadow-custom border-0 rounded-4 bg-primary text-white h-100">
                            <div class="card-body p-5">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="bg-white p-3 rounded-4 shadow-sm">
                                        <i class="fa fa-wallet fs-4 text-primary"></i>
                                    </div>
                                    <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-bold shadow-sm">Live</span>
                                </div>
                                <div class="small fw-medium mb-1" style="color: rgba(255,255,255,0.8)">Wallet Balance</div>
                                <h3 class="fw-bold mb-0 text-white">₹{{ number_format($stats['wallet_balance'], 2) }}</h3>
                            </div>
                        </div>
                    </div>

                    <!-- Total Revenue -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card shadow-custom border-0 rounded-4 bg-success text-white h-100">
                            <div class="card-body p-5">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="bg-white p-3 rounded-4 shadow-sm">
                                        <i class="fa fa-indian-rupee-sign fs-4 text-success"></i>
                                    </div>
                                    <span class="badge bg-white text-success rounded-pill px-3 py-2 fw-bold shadow-sm">Earned</span>
                                </div>
                                <div class="small fw-medium mb-1" style="color: rgba(255,255,255,0.8)">Total Revenue</div>
                                <h3 class="fw-bold mb-0 text-white">₹{{ number_format($stats['total_revenue'], 2) }}</h3>
                            </div>
                        </div>
                    </div>

                    <!-- Total Orders -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card shadow-custom border-0 rounded-4 bg-white h-100 border-top border-warning border-4">
                            <div class="card-body p-5">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="bg-warning bg-opacity-10 p-3 rounded-4 text-warning">
                                        <i class="fa fa-shopping-bag fs-4"></i>
                                    </div>
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2 fw-bold">Orders</span>
                                </div>
                                <div class="small fw-medium text-muted mb-1">Lifetime Orders</div>
                                <h3 class="fw-bold mb-0 text-dark">{{ number_format($stats['total_orders']) }}</h3>
                            </div>
                        </div>
                    </div>

                    <!-- Product Count -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card shadow-custom border-0 rounded-4 bg-white h-100 border-top border-info border-4">
                            <div class="card-body p-5">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="bg-info bg-opacity-10 p-3 rounded-4 text-info">
                                        <i class="fa fa-box fs-4"></i>
                                    </div>
                                    <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-2 fw-bold">Catalog</span>
                                </div>
                                <div class="small fw-medium text-muted mb-1">Total Products</div>
                                <h3 class="fw-bold mb-0 text-dark">{{ number_format($stats['total_products']) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Top 10 Best Selling Products -->
                    <div class="col-xl-8">
                        <div class="card shadow-custom border-0 rounded-4 h-100">
                            <div class="card-header bg-white border-0 p-5 d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold mb-0">Top 10 Best Performance Products</h5>
                                <div class="bg-danger bg-opacity-10 p-2 rounded-circle">
                                    <i class="fa fa-fire text-danger"></i>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="px-5 border-0">Product Name</th>
                                                <th class="border-0">Category</th>
                                                <th class="border-0 text-center">Qty Sold</th>
                                                <th class="border-0 text-end px-5">Sales Index</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($topSellingProducts as $product)
                                                @php
                                                    $item = $product->foodItem ?? $product->grocery;
                                                    $name = $item->name ?? $item->product_name ?? 'Unknown Product';
                                                @endphp
                                                <tr>
                                                    <td class="px-5 py-4">
                                                        <div class="fw-bold text-dark">{{ $name }}</div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3">{{ $product->foodItem ? 'Food' : 'Ecommerce' }}</span>
                                                    </td>
                                                    <td class="text-center fw-bold text-dark">{{ $product->total_sold }}</td>
                                                    <td class="text-end px-5">
                                                        <div class="progress rounded-pill bg-light" style="height: 8px; width: 100px; margin-left: auto;">
                                                            <div class="progress-bar bg-success" style="width: {{ min(100, $product->total_sold * 10) }}%"></div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center p-5 text-muted">No sales data recorded yet</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Highest Rated Products -->
                    <div class="col-xl-4">
                        <div class="card shadow-custom border-0 rounded-4 h-100">
                            <div class="card-header bg-white border-0 p-5 d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold mb-0">Highest Rated Products</h5>
                                <i class="fa fa-star text-warning"></i>
                            </div>
                            <div class="card-body p-5 pt-0">
                                <div class="list-group list-group-flush">
                                    @forelse($topRatedProducts as $rating)
                                        @php
                                            $item = $rating->foodItem ?? $rating->grocery;
                                            $name = $item->name ?? $item->product_name ?? 'Unknown Product';
                                        @endphp
                                        <div class="list-group-item px-0 py-4 border-0 border-bottom">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <div class="fw-bold text-dark text-truncate me-2" style="max-width: 150px;">{{ $name }}</div>
                                                <div class="text-warning small d-flex gap-1">
                                                    @for($i=1; $i<=5; $i++)
                                                        <i class="fa{{ $i <= round($rating->avg_rating) ? 's' : 'r' }} fa-star"></i>
                                                    @endfor
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center small">
                                                <span class="text-muted">{{ number_format($rating->avg_rating, 1) }} Average</span>
                                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2">{{ $rating->total_reviews }} Reviews</span>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-5 text-muted">
                                            <i class="fa fa-comment-slash fs-2 mb-2 d-block"></i>
                                            No reviews received yet
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Order Transactions -->
                    <div class="col-12 mt-4">
                        <div class="card shadow-custom border-0 rounded-4">
                            <div class="card-header bg-white border-0 p-5 d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold mb-0">Recent Order Transactions</h5>
                                <a href="#" class="btn btn-sm btn-light rounded-pill px-3 fw-bold text-primary">View All</a>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="px-5 border-0">Order #</th>
                                                <th class="border-0">Customer</th>
                                                <th class="border-0">Earnings (Items)</th>
                                                <th class="border-0">Status</th>
                                                <th class="border-0 text-end px-5">Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($recentOrders as $order)
                                                <tr>
                                                    <td class="px-5 py-4">
                                                        <span class="fw-bold text-primary">#{{ $order->order_no }}</span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <div class="bg-secondary bg-opacity-10 rounded-circle p-2 text-center" style="width: 32px; height: 32px; line-height: 16px;">
                                                                <small class="fw-bold">{{ strtoupper(substr($order->customer->name ?? 'N', 0, 1)) }}</small>
                                                            </div>
                                                            <span class="text-dark">{{ $order->customer->name ?? 'Guest Customer' }}</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold text-success">₹{{ number_format($order->items->sum('total_price'), 2) }}</span>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $statusClass = [
                                                                'pending' => 'bg-warning',
                                                                'delivered' => 'bg-success',
                                                                'cancelled' => 'bg-danger',
                                                                'processing' => 'bg-info'
                                                            ][$order->order_status] ?? 'bg-secondary';
                                                        @endphp
                                                        <span class="badge {{ $statusClass }} bg-opacity-10 text-{{ str_replace('bg-', '', $statusClass) }} rounded-pill px-3 py-2">
                                                            {{ strtoupper($order->order_status) }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end px-5 text-muted small">
                                                        {{ $order->created_at->format('M d, Y') }}<br>
                                                        <span class="fz-10px">{{ $order->created_at->format('h:i A') }}</span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center p-5 text-muted">No recent transactions found</td>
                                                </tr>
                                            @endforelse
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
