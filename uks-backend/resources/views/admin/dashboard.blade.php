@extends('admin.layouts.app')
@section('content')
    <div class="app-content-wrapper pt-13 pb-13 px-5">
        <div class="container-fluid">
            <div class="page-header pb-7 d-flex justify-content-between align-items-center flex-wrap gap-4">
                <div>
                    <h2 class="fw-semibold fs-7 mb-1">Business Dashboard</h2>
                    <p class="text-muted mb-0">Overview of Ecommerce & Food Delivery performance</p>
                </div>
                <div class="text-end">
                    <form action="{{ route('admin.dashboard') }}" method="GET"
                        class="d-flex align-items-center gap-2 bg-white p-2 rounded-4 shadow-sm border">
                        <div class="d-flex align-items-center gap-1">
                            <label class="small fw-bold text-muted mb-0">Period:</label>
                            <select name="filter_type" id="filter_type"
                                class="form-select form-select-sm border-0 bg-light rounded-pill" style="min-width: 120px;"
                                onchange="toggleCustomDates(this.value)">
                                <option value="today" {{ $filterType == 'today' ? 'selected' : '' }}>Today</option>
                                <option value="yesterday" {{ $filterType == 'yesterday' ? 'selected' : '' }}>Yesterday
                                </option>
                                <option value="last_7_days" {{ $filterType == 'last_7_days' ? 'selected' : '' }}>Last 7 Days
                                </option>
                                <option value="this_week" {{ $filterType == 'this_week' ? 'selected' : '' }}>This Week
                                </option>
                                <option value="this_month" {{ $filterType == 'this_month' ? 'selected' : '' }}>This Month
                                </option>
                                <option value="quarterly" {{ $filterType == 'quarterly' ? 'selected' : '' }}>Quarterly
                                </option>
                                <option value="this_year" {{ $filterType == 'this_year' ? 'selected' : '' }}>This Year
                                </option>
                                <option value="previous_year" {{ $filterType == 'previous_year' ? 'selected' : '' }}>Previous
                                    Year</option>
                                <option value="custom" {{ $filterType == 'custom' ? 'selected' : '' }}>Custom Range</option>
                            </select>
                        </div>

                        <div id="custom_date_inputs" class="d-flex align-items-center gap-2"
                            style="display: {{ $filterType == 'custom' ? 'flex' : 'none' }} !important;">
                            <div class="d-flex align-items-center gap-1">
                                <label class="small fw-bold text-muted mb-0">From:</label>
                                <input type="date" name="start_date" value="{{ $startDate }}"
                                    class="form-control form-control-sm border-0 bg-light rounded-pill">
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <label class="small fw-bold text-muted mb-0">To:</label>
                                <input type="date" name="end_date" value="{{ $endDate }}"
                                    class="form-control form-control-sm border-0 bg-light rounded-pill">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">
                            <i class="fa fa-filter me-1"></i> Filter
                        </button>
                    </form>
                </div>
            </div>

            <!-- Notification Center -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="card shadow-custom border-0 rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                                <i class="fa fa-bell text-primary"></i> Recent Notifications
                                <span class="badge bg-danger rounded-pill">{{ $notifications->count() }}</span>
                            </h6>
                            <a href="#" class="small text-decoration-none text-primary fw-bold">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                @forelse($notifications as $notify)
                                    <div class="list-group-item p-4 border-0 border-bottom">
                                        <div class="d-flex align-items-center gap-4">
                                            <div class="flex-shrink-0 bg-{{ $notify['color'] }}-subtle p-3 rounded-4">
                                                <i class="fa {{ $notify['icon'] }} text-{{ $notify['color'] }} fs-5"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <h6 class="fw-bold mb-0 text-dark">{{ $notify['title'] }}</h6>
                                                    <small class="text-muted">{{ $notify['time'] }}</small>
                                                </div>
                                                <p class="text-muted small mb-0">{{ $notify['message'] }}</p>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <button class="btn btn-sm btn-light rounded-pill px-3 fw-bold">Action</button>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-5 text-center text-muted">
                                        <i class="fa fa-check-circle fs-1 mb-3 text-success"></i>
                                        <p class="mb-0">All caught up! No pending notifications.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="page-content">
                <!-- Stats Row 1: Vendors & Products -->
                <div class="row g-4 mb-4">
                    <!-- Revenue Card -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card shadow-custom border-0 rounded-4 overflow-hidden h-100">
                            <div class="card-body p-5">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="bg-success-subtle text-success p-3 rounded-3">
                                        <i class="fa fa-indian-rupee-sign fs-4"></i>
                                    </div>
                                    <h6 class="text-muted mb-0 fw-semibold">Total Revenue</h6>
                                </div>
                                <h3 class="fw-bold mb-1">₹{{ number_format($stats['total_revenue'], 2) }}</h3>
                                <p class="small text-muted mb-0">Delivered orders only</p>
                            </div>
                        </div>
                    </div>

                    <!-- Drivers Card -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card shadow-custom border-0 rounded-4 overflow-hidden h-100">
                            <div class="card-body p-5">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="bg-primary-subtle text-primary p-3 rounded-3">
                                        <i class="fa fa-motorcycle fs-4"></i>
                                    </div>
                                    <h6 class="text-muted mb-0 fw-semibold">Delivery Partners</h6>
                                </div>
                                <h3 class="fw-bold mb-1">{{ $stats['total_drivers'] }}</h3>
                                <p class="small mb-0">
                                    <span class="text-success fw-bold">{{ $stats['active_drivers'] }}</span> Active
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Grocery Stats -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card shadow-custom border-0 rounded-4 overflow-hidden h-100">
                            <div class="card-body p-5">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="bg-info-subtle text-info p-3 rounded-3">
                                        <i class="fa fa-shopping-basket fs-4"></i>
                                    </div>
                                    <h6 class="text-muted mb-0 fw-semibold">Ecommerce / Grocery</h6>
                                </div>
                                <div class="row">
                                    <div class="col-6 border-end">
                                        <div class="small text-muted">Vendors</div>
                                        <div class="fw-bold fs-6">{{ $stats['vendors_grocery'] }}</div>
                                    </div>
                                    <div class="col-6 ps-4">
                                        <div class="small text-muted">Products</div>
                                        <div class="fw-bold fs-6">{{ $stats['products_grocery'] }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Food Stats -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card shadow-custom border-0 rounded-4 overflow-hidden h-100">
                            <div class="card-body p-5">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="bg-warning-subtle text-warning p-3 rounded-3">
                                        <i class="fa fa-utensils fs-4"></i>
                                    </div>
                                    <h6 class="text-muted mb-0 fw-semibold">Food Delivery</h6>
                                </div>
                                <div class="row">
                                    <div class="col-6 border-end">
                                        <div class="small text-muted">Restaurants</div>
                                        <div class="fw-bold fs-6">{{ $stats['vendors_restaurant'] }}</div>
                                    </div>
                                    <div class="col-6 ps-4">
                                        <div class="small text-muted">Food Items</div>
                                        <div class="fw-bold fs-6">{{ $stats['products_food'] }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Orders Stats -->
                <div class="mt-4">
                    <h5 class="fw-bold mb-3">Product Orders Overview</h5>
                    <div class="row g-4 mb-4">
                        <div class="col-xl-3 col-md-6">
                            <div
                                class="card shadow-custom border-0 rounded-4 overflow-hidden h-100 border-start border-primary border-4">
                                <div class="card-body p-4">
                                    <div class="text-muted small fw-semibold mb-1">Total Orders</div>
                                    <h4 class="fw-bold mb-0">{{ $stats['product_orders_total'] }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div
                                class="card shadow-custom border-0 rounded-4 overflow-hidden h-100 border-start border-success border-4">
                                <div class="card-body p-4">
                                    <div class="text-muted small fw-semibold mb-1">Completed Orders</div>
                                    <h4 class="fw-bold mb-0">{{ $stats['product_orders_completed'] }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div
                                class="card shadow-custom border-0 rounded-4 overflow-hidden h-100 border-start border-warning border-4">
                                <div class="card-body p-4">
                                    <div class="text-muted small fw-semibold mb-1">Pending Orders</div>
                                    <h4 class="fw-bold mb-0">{{ $stats['product_orders_pending'] }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div
                                class="card shadow-custom border-0 rounded-4 overflow-hidden h-100 border-start border-info border-4">
                                <div class="card-body p-4">
                                    <div class="text-muted small fw-semibold mb-1">Received Orders</div>
                                    <h4 class="fw-bold mb-0">{{ $stats['product_orders_received'] }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Restaurant Orders Stats -->
                <div class="mt-4">
                    <h5 class="fw-bold mb-3">Restaurant Orders Overview</h5>
                    <div class="row g-4 mb-4">
                        <div class="col-xl-3 col-md-6">
                            <div
                                class="card shadow-custom border-0 rounded-4 overflow-hidden h-100 border-start border-primary border-4">
                                <div class="card-body p-4">
                                    <div class="text-muted small fw-semibold mb-1">Total Orders</div>
                                    <h4 class="fw-bold mb-0">{{ $stats['restaurant_orders_total'] }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div
                                class="card shadow-custom border-0 rounded-4 overflow-hidden h-100 border-start border-success border-4">
                                <div class="card-body p-4">
                                    <div class="text-muted small fw-semibold mb-1">Completed Orders</div>
                                    <h4 class="fw-bold mb-0">{{ $stats['restaurant_orders_completed'] }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div
                                class="card shadow-custom border-0 rounded-4 overflow-hidden h-100 border-start border-warning border-4">
                                <div class="card-body p-4">
                                    <div class="text-muted small fw-semibold mb-1">Pending Orders</div>
                                    <h4 class="fw-bold mb-0">{{ $stats['restaurant_orders_pending'] }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div
                                class="card shadow-custom border-0 rounded-4 overflow-hidden h-100 border-start border-info border-4">
                                <div class="card-body p-4">
                                    <div class="text-muted small fw-semibold mb-1">Received Orders</div>
                                    <h4 class="fw-bold mb-0">{{ $stats['restaurant_orders_received'] }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Verification & Vendor Summary Section -->
                <div class="row g-4 mt-2 mb-5">
                    <!-- Unverified Section -->
                    <div class="col-xl-6">
                        <div class="card shadow-custom border-0 rounded-4 h-100 bg-danger-subtle">
                            <div class="card-body p-5">
                                <h5 class="fw-bold text-danger mb-4 d-flex align-items-center gap-2">
                                    <i class="fa fa-user-clock"></i> Pending Verification (Unverified)
                                </h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="bg-white p-4 rounded-4 shadow-sm">
                                            <div class="small text-muted fw-bold mb-2">Vendors</div>
                                            <div
                                                class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                                                <span class="small text-muted">Restaurants</span>
                                                <span
                                                    class="fw-bold text-danger">{{ $stats['unverified_vendors_restaurant'] }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="small text-muted">Ecommerce</span>
                                                <span
                                                    class="fw-bold text-danger">{{ $stats['unverified_vendors_grocery'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="bg-white p-4 rounded-4 shadow-sm">
                                            <div class="small text-muted fw-bold mb-2">Inventory (Unverified)</div>
                                            <div
                                                class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                                                <span class="small text-muted">Food Items</span>
                                                <span
                                                    class="fw-bold text-danger">{{ $stats['unverified_products_food'] }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="small text-muted">Products</span>
                                                <span
                                                    class="fw-bold text-danger">{{ $stats['unverified_products_grocery'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="bg-white p-3 rounded-4 shadow-sm text-center">
                                            <span class="small text-muted me-2">Unverified Drivers:</span>
                                            <span
                                                class="fw-bold text-danger h5 mb-0">{{ $stats['unverified_drivers'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Verified Section -->
                    <div class="col-xl-6">
                        <div class="card shadow-custom border-0 rounded-4 h-100 bg-success-subtle">
                            <div class="card-body p-5">
                                <h5 class="fw-bold text-success mb-4 d-flex align-items-center gap-2">
                                    <i class="fa fa-user-check"></i> Active Partners (Verified)
                                </h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="bg-white p-4 rounded-4 shadow-sm">
                                            <div class="small text-muted fw-bold mb-2">Vendors</div>
                                            <div
                                                class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                                                <span class="small text-muted">Restaurants</span>
                                                <span
                                                    class="fw-bold text-success">{{ $stats['verified_vendors_restaurant'] }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="small text-muted">Ecommerce</span>
                                                <span
                                                    class="fw-bold text-success">{{ $stats['verified_vendors_grocery'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="bg-white p-4 rounded-4 shadow-sm">
                                            <div class="small text-muted fw-bold mb-2">Inventory (Active)</div>
                                            <div
                                                class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                                                <span class="small text-muted">Food Items</span>
                                                <span
                                                    class="fw-bold text-success">{{ $stats['verified_products_food'] }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="small text-muted">Products</span>
                                                <span
                                                    class="fw-bold text-success">{{ $stats['verified_products_grocery'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="bg-white p-3 rounded-4 shadow-sm text-center">
                                            <span class="small text-muted me-2">Verified Drivers:</span>
                                            <span
                                                class="fw-bold text-success h5 mb-0">{{ $stats['verified_drivers'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Vendor Product List -->
                    <div class="col-12 mt-4">
                        <div class="card shadow-custom border-0 rounded-4">
                            <div class="card-header bg-white border-0 p-5 pb-0">
                                <h5 class="fw-bold text-dark mb-0">Latest 10 Registered Vendors</h5>
                            </div>
                            <div class="card-body p-5">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Vendor Name</th>
                                                <th>Shop Name</th>
                                                <th>Category</th>
                                                <th class="text-center">Products (Grocery)</th>
                                                <th class="text-center">Food Items</th>
                                                <th class="text-center">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($vendorProductSummary as $vendor)
                                                <tr>
                                                    <td class="fw-bold">{{ $vendor->name }}</td>
                                                    <td>{{ $vendor->shop ?? 'N/A' }}</td>
                                                    <td>
                                                        <span
                                                            class="badge {{ $vendor->category == 'Restaurant' ? 'bg-warning-subtle text-warning' : 'bg-info-subtle text-info' }}">
                                                            {{ $vendor->category }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">{{ $vendor->groceries_count }}</td>
                                                    <td class="text-center">{{ $vendor->food_items_count }}</td>
                                                    <td class="text-center">
                                                        @if($vendor->status == 1)
                                                            <span class="badge bg-success">Verified</span>
                                                        @else
                                                            <span class="badge bg-danger">Unverified</span>
                                                        @endif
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

                <!-- Main Content Section -->
                    <div class="row g-4">
                        <!-- Sales Chart -->
                        <div class="col-xl-8">
                            <div class="card shadow-custom border-0 rounded-4 h-100">
                                <div class="card-header bg-white border-0 p-5 pb-0">
                                    <h5 class="fw-bold text-dark mb-0">Order Trends (Last 7 Days)</h5>
                                </div>
                                <div class="card-body p-5">
                                    <div id="ordersChart" style="height: 350px;"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Order Counts Card -->
                        <div class="col-xl-4">
                            <div class="card shadow-custom border-0 rounded-4 mb-4">
                                <div class="card-body p-5 text-center">
                                    <h6 class="text-muted fw-semibold mb-4">Total Orders Overview</h6>
                                    <div class="d-flex justify-content-around align-items-center">
                                        <div>
                                            <div class="h3 fw-bold text-primary mb-0">{{ $stats['orders_ecommerce'] }}</div>
                                            <div class="small text-muted">Ecommerce</div>
                                        </div>
                                        <div class="vr mx-3"></div>
                                        <div>
                                            <div class="h3 fw-bold text-warning mb-0">{{ $stats['orders_food'] }}</div>
                                            <div class="small text-muted">Food Order</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Recent Orders -->
                            <div class="card shadow-custom border-0 rounded-4">
                                <div class="card-header bg-white border-0 p-5 pb-2">
                                    <h6 class="fw-bold text-dark mb-0">Recent Orders</h6>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <tbody>
                                                @foreach($recentOrders as $order)
                                                    <tr class="border-transparent">
                                                        <td class="ps-5">
                                                            <div class="fw-bold small">{{ $order->order_no }}</div>
                                                            <div class="text-muted" style="font-size: 10px;">{{ $order->created_at->diffForHumans() }}</div>
                                                        </td>
                                                        <td>
                                                            <span class="small">{{ $order->customer->name ?? 'User' }}</span>
                                                        </td>
                                                        <td class="pe-5 text-end">
                                                            <span class="badge {{ $order->type == 'food' ? 'bg-warning-subtle text-warning' : 'bg-primary-subtle text-primary' }} small">
                                                                {{ ucfirst($order->type) }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="p-4 text-center border-top">
                                        <a href="{{ route('orders.index', 'ecommerce') }}" class="btn btn-sm btn-light-primary rounded-pill px-4">View All</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    window.toggleCustomDates = function(val) {
                        const customInputs = document.getElementById('custom_date_inputs');
                        if (val === 'custom') {
                            customInputs.style.setProperty('display', 'flex', 'important');
                        } else {
                            customInputs.style.setProperty('display', 'none', 'important');
                        }
                    };

                    var options = {
                        series: [{
                            name: 'Ecommerce',
                            data: @json($ecommerceData)
                        }, {
                            name: 'Food Delivery',
                            data: @json($foodData)
                        }],
                        chart: {
                            type: 'area',
                            height: 350,
                            toolbar: { show: false },
                            zoom: { enabled: false }
                        },
                        colors: ['#0d6efd', '#ffc107'],
                        dataLabels: { enabled: false },
                        stroke: {
                            curve: 'smooth',
                            width: 3
                        },
                        xaxis: {
                            categories: @json($dates),
                            axisBorder: { show: false },
                            axisTicks: { show: false }
                        },
                        fill: {
                            type: 'gradient',
                            gradient: {
                                shadeIntensity: 1,
                                opacityFrom: 0.45,
                                opacityTo: 0.05,
                                stops: [20, 100, 100, 100]
                            }
                        },
                        grid: {
                            borderColor: '#f1f1f1',
                            strokeDashArray: 4,
                        },
                        legend: {
                            position: 'top',
                            horizontalAlign: 'right',
                        }
                    };

                    var chart = new ApexCharts(document.querySelector("#ordersChart"), options);
                    chart.render();
                });
            </script>
            <style>
                .bg-primary-subtle { background-color: rgba(13, 110, 253, 0.1) !important; }
                .bg-success-subtle { background-color: rgba(25, 135, 84, 0.1) !important; }
                .bg-info-subtle { background-color: rgba(13, 202, 240, 0.1) !important; }
                .bg-warning-subtle { background-color: rgba(255, 193, 7, 0.1) !important; }
                .btn-light-primary { background-color: #f0f7ff; color: #0d6efd; border: 1px solid #e1efff; }
                .btn-light-primary:hover { background-color: #0d6efd; color: #fff; }
                .shadow-custom { box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.05) !important; }
                .border-transparent { border-color: transparent !important; }
            </style>
        @endpush
@endsection