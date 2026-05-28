<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\OrderItemDelivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $driver = Auth::guard('driver')->user();
        
        // Fetch ALL active deliveries for the driver
        $activeDeliveries = OrderItemDelivery::with([
            'order.address', 
            'orderItem.grocery',
            'orderItem.foodItem',
            'orderItem.foodAddon',
            'orderItem.variant', 
            'orderItem.foodVariant',
            'vendor'
        ])
        ->where('driver_id', $driver->id)
        ->whereNotIn('status', ['delivered', 'cancelled'])
        ->latest()
        ->get();

        // Categorize for UI tabs
        $ecommerceActive = $activeDeliveries->filter(fn($d) => $d->orderItem?->grocery_id !== null);
        $foodActive = $activeDeliveries->filter(fn($d) => $d->orderItem?->food_item_id !== null || $d->orderItem?->food_addon_id !== null);

        // Calculate stats
        $todayDeliveredCount = OrderItemDelivery::where('driver_id', $driver->id)
            ->whereDate('delivered_at', now())
            ->where('status', 'delivered')
            ->count();

        $totalEarningsToday = OrderItemDelivery::where('driver_id', $driver->id)
            ->whereDate('delivered_at', now())
            ->where('status', 'delivered')
            ->sum('delivery_fee');

        $payoutConfigs = \App\Models\DeliveryPartnerPayout::where('status', 1)->get();

        return view('driver.dashboard', compact('driver', 'ecommerceActive', 'foodActive', 'activeDeliveries', 'totalEarningsToday', 'todayDeliveredCount', 'payoutConfigs'));
    }

    public function orders(Request $request)
    {
        $driver = Auth::guard('driver')->user();
        $type = $request->query('type', 'ecommerce');
        
        $query = OrderItemDelivery::with(['order', 'orderItem.grocery', 'orderItem.foodItem', 'orderItem.foodAddon', 'vendor'])
            ->where('driver_id', $driver->id)
            ->whereIn('status', ['delivered', 'cancelled']);

        if ($type === 'food') {
            $query->whereHas('orderItem', function($q) {
                $q->where(function($sq) {
                    $sq->whereNotNull('food_item_id')
                       ->orWhereNotNull('food_addon_id');
                });
            });
        } else {
            $query->whereHas('orderItem', function($q) {
                $q->whereNotNull('grocery_id');
            });
        }

        $pastOrders = $query->latest()
            ->paginate(20)
            ->appends(['type' => $type]);

        return view('driver.orders', compact('driver', 'pastOrders', 'type'));
    }

    public function earnings()
    {
        $driver = Auth::guard('driver')->user();
        
        // Total Lifetime Earnings
        $totalEarnings = OrderItemDelivery::where('driver_id', $driver->id)
            ->where('status', 'delivered')
            ->sum('delivery_fee');

        // This Week's Earnings
        $weekEarnings = OrderItemDelivery::where('driver_id', $driver->id)
            ->where('status', 'delivered')
            ->whereBetween('delivered_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('delivery_fee');

        // Today's Earnings
        $todayEarnings = OrderItemDelivery::where('driver_id', $driver->id)
            ->where('status', 'delivered')
            ->whereDate('delivered_at', now())
            ->sum('delivery_fee');

        // Daily Breakdown (Last 30 days)
        $dailyEarnings = OrderItemDelivery::where('driver_id', $driver->id)
            ->where('status', 'delivered')
            ->where('delivered_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(delivered_at) as date, SUM(delivery_fee) as total, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        return view('driver.earnings', compact('driver', 'totalEarnings', 'weekEarnings', 'todayEarnings', 'dailyEarnings'));
    }
}
