<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filterType = $request->get('filter_type', 'last_7_days');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        switch ($filterType) {
            case 'today':
                $startDate = now()->format('Y-m-d');
                $endDate = now()->format('Y-m-d');
                break;
            case 'yesterday':
                $startDate = now()->subDay()->format('Y-m-d');
                $endDate = now()->subDay()->format('Y-m-d');
                break;
            case 'this_week':
                $startDate = now()->startOfWeek()->format('Y-m-d');
                $endDate = now()->endOfWeek()->format('Y-m-d');
                break;
            case 'this_month':
                $startDate = now()->startOfMonth()->format('Y-m-d');
                $endDate = now()->endOfMonth()->format('Y-m-d');
                break;
            case 'quarterly':
                $startDate = now()->startOfQuarter()->format('Y-m-d');
                $endDate = now()->endOfQuarter()->format('Y-m-d');
                break;
            case 'this_year':
                $startDate = now()->startOfYear()->format('Y-m-d');
                $endDate = now()->endOfYear()->format('Y-m-d');
                break;
            case 'previous_year':
                $startDate = now()->subYear()->startOfYear()->format('Y-m-d');
                $endDate = now()->subYear()->endOfYear()->format('Y-m-d');
                break;
            case 'custom':
                // Use provided start_date and end_date
                break;
            default:
                $startDate = $startDate ?: now()->subDays(6)->format('Y-m-d');
                $endDate = $endDate ?: now()->format('Y-m-d');
                break;
        }

        $queryStartDate = $startDate . ' 00:00:00';
        $queryEndDate = $endDate . ' 23:59:59';

        $stats = [
            'vendors_grocery' => \App\Models\Vendor::where('category', 'Grocery')->count(),
            'vendors_restaurant' => \App\Models\Vendor::where('category', 'Restaurant')->count(),

            'products_grocery' => \App\Models\Grocery::count(),
            'products_food' => \App\Models\FoodItem::count(),

            'orders_ecommerce' => \App\Models\Order::where('type', 'ecommerce')
                ->whereBetween('created_at', [$queryStartDate, $queryEndDate])->count(),
            'orders_food' => \App\Models\Order::where('type', 'food')
                ->whereBetween('created_at', [$queryStartDate, $queryEndDate])->count(),

            'total_revenue' => \App\Models\Order::where('order_status', 'delivered')
                ->whereBetween('created_at', [$queryStartDate, $queryEndDate])->sum('total_amount'),
            'total_drivers' => \App\Models\Driver::count(),
            'active_drivers' => \App\Models\Driver::where('status', 1)->count(),

            // Detailed Product Orders
            'product_orders_total' => \App\Models\Order::where('type', 'ecommerce')
                ->whereBetween('created_at', [$queryStartDate, $queryEndDate])->count(),
            'product_orders_completed' => \App\Models\Order::where('type', 'ecommerce')->where('order_status', 'delivered')
                ->whereBetween('created_at', [$queryStartDate, $queryEndDate])->count(),
            'product_orders_pending' => \App\Models\Order::where('type', 'ecommerce')->where('order_status', 'pending')
                ->whereBetween('created_at', [$queryStartDate, $queryEndDate])->count(),
            'product_orders_received' => \App\Models\Order::where('type', 'ecommerce')->whereIn('order_status', ['placed', 'confirmed'])
                ->whereBetween('created_at', [$queryStartDate, $queryEndDate])->count(),

            // Detailed Restaurant Orders
            'restaurant_orders_total' => \App\Models\Order::where('type', 'food')
                ->whereBetween('created_at', [$queryStartDate, $queryEndDate])->count(),
            'restaurant_orders_completed' => \App\Models\Order::where('type', 'food')->where('order_status', 'delivered')
                ->whereBetween('created_at', [$queryStartDate, $queryEndDate])->count(),
            'restaurant_orders_pending' => \App\Models\Order::where('type', 'food')->where('order_status', 'pending')
                ->whereBetween('created_at', [$queryStartDate, $queryEndDate])->count(),
            'restaurant_orders_received' => \App\Models\Order::where('type', 'food')->whereIn('order_status', ['placed', 'confirmed'])
                ->whereBetween('created_at', [$queryStartDate, $queryEndDate])->count(),

            // Detailed Verification & Category Stats
            'verified_vendors_restaurant' => \App\Models\Vendor::where('status', 1)->where('category', 'Restaurant')->count(),
            'verified_vendors_grocery' => \App\Models\Vendor::where('status', 1)->where('category', 'Grocery')->count(),
            'unverified_vendors_restaurant' => \App\Models\Vendor::where('status', 0)->where('category', 'Restaurant')->count(),
            'unverified_vendors_grocery' => \App\Models\Vendor::where('status', 0)->where('category', 'Grocery')->count(),

            'verified_drivers' => \App\Models\Driver::where('status', 1)->count(),
            'unverified_drivers' => \App\Models\Driver::where('status', 0)->count(),

            // Product counts by vendor status
            'verified_products_food' => \App\Models\FoodItem::whereHas('vendor', fn($q) => $q->where('status', 1))->count(),
            'verified_products_grocery' => \App\Models\Grocery::whereHas('vendor', fn($q) => $q->where('status', 1))->count(),
            'unverified_products_food' => \App\Models\FoodItem::whereHas('vendor', fn($q) => $q->where('status', 0))->count(),
            'unverified_products_grocery' => \App\Models\Grocery::whereHas('vendor', fn($q) => $q->where('status', 0))->count(),

            // Product Approval Status
            'approved_food_items' => \App\Models\FoodItem::where('status', 1)->count(),
            'unapproved_food_items' => \App\Models\FoodItem::where('status', 0)->count(),
            'approved_groceries' => \App\Models\Grocery::count(), // All considered active as no separate status column exists
            'unapproved_groceries' => 0,
        ];

        // Notifications / Recent Activities
        $notifications = collect();

        // 1. New Orders Received
        $newOrders = \App\Models\Order::whereIn('order_status', ['placed', 'pending'])->latest()->limit(3)->get();
        foreach ($newOrders as $o) {
            $notifications->push([
                'type' => 'order',
                'title' => 'New Order Received',
                'message' => "Order #{$o->order_no} for ₹" . number_format($o->total_amount, 2),
                'time' => $o->created_at->diffForHumans(),
                'icon' => 'fa-shopping-basket',
                'color' => 'success'
            ]);
        }

        // 2. Pending Vendors
        $pendingVendors = \App\Models\Vendor::where('status', 0)->latest()->limit(3)->get();
        foreach ($pendingVendors as $v) {
            $notifications->push([
                'type' => 'vendor',
                'title' => 'Vendor Signup',
                'message' => "{$v->name} ({$v->shop}) is awaiting verification.",
                'time' => $v->created_at->diffForHumans(),
                'icon' => 'fa-store',
                'color' => 'warning'
            ]);
        }

        // 3. Unverified Drivers
        $pendingDrivers = \App\Models\Driver::where('status', 0)->latest()->limit(3)->get();
        foreach ($pendingDrivers as $d) {
            $notifications->push([
                'type' => 'driver',
                'title' => 'Driver Application',
                'message' => "{$d->name} applied as a delivery partner.",
                'time' => $d->created_at->diffForHumans(),
                'icon' => 'fa-id-card',
                'color' => 'info'
            ]);
        }

        // 4. Cancelled Orders
        $cancelledOrders = \App\Models\Order::where('order_status', 'cancelled')->latest()->limit(3)->get();
        foreach ($cancelledOrders as $co) {
            $notifications->push([
                'type' => 'cancelled',
                'title' => 'Order Cancelled',
                'message' => "Order #{$co->order_no} has been cancelled.",
                'time' => $co->updated_at->diffForHumans(),
                'icon' => 'fa-times-circle',
                'color' => 'danger'
            ]);
        }

        // 5. New Contact Messages
        $unreadMessages = \App\Models\ContactMessage::where('status', 0)->latest()->limit(3)->get();
        foreach ($unreadMessages as $m) {
            $notifications->push([
                'type' => 'message',
                'title' => 'Contact Inquiry',
                'message' => "From {$m->name}: " . \Illuminate\Support\Str::limit($m->message, 30),
                'time' => $m->created_at->diffForHumans(),
                'icon' => 'fa-envelope',
                'color' => 'indigo'
            ]);
        }

        $notifications = $notifications->sortByDesc(function ($item) {
            return \Carbon\Carbon::parse($item['time'])->timestamp ?? 0;
        })->values();

        // Vendor Product Summary (Latest 10)
        $vendorProductSummary = \App\Models\Vendor::withCount(['groceries', 'foodItems'])
            ->latest()
            ->limit(10)
            ->get();

        // Recent Orders (Not filtered by date as usually we want to see the latest overall)
        $recentOrders = \App\Models\Order::with(['customer'])
            ->latest()
            ->limit(5)
            ->get();

        // Chart Data (Based on selected range)
        $dates = collect();
        $ecommerceData = collect();
        $foodData = collect();

        $period = \Carbon\CarbonPeriod::create($startDate, $endDate);

        foreach ($period as $date) {
            $formattedDate = $date->format('Y-m-d');
            $dates->push($date->format('d M'));

            $ecommerceData->push(\App\Models\Order::where('type', 'ecommerce')
                ->whereDate('created_at', $formattedDate)
                ->count());

            $foodData->push(\App\Models\Order::where('type', 'food')
                ->whereDate('created_at', $formattedDate)
                ->count());
        }

        return view('admin.dashboard', compact('stats', 'recentOrders', 'dates', 'ecommerceData', 'foodData', 'startDate', 'endDate', 'filterType', 'vendorProductSummary', 'notifications'));
    }

}
