<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemDelivery;
use App\Models\DeliveryPartnerPayout;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request, $type = 'ecommerce')
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);

        // Fetch orders with search filter and custom pagination
        $orders = Order::with(['customer', 'driver'])
            ->where('type', $type)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_no', 'like', "%{$search}%")
                      ->orWhereHas('customer', function ($cq) use ($search) {
                          $cq->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        // Fetch active drivers for the assignment dropdown
        $drivers = Driver::where('status', 1)->get();

        return view('admin.orders.index', compact('orders', 'drivers', 'type', 'search', 'perPage'));
    }

    public function assignDriver(Request $request, $id)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,id'
        ]);

        $order = Order::with('items')->findOrFail($id);
        
        DB::beginTransaction();
        try {
            $order->driver_id = $request->driver_id;
            $order->save();

            // Group items by vendor to calculate fees per vendor-trip segment
            $groupedItems = $order->items->groupBy('vendor_id');

            foreach ($groupedItems as $vendorId => $vendorItems) {
                // Get delivery payout configuration based on item type
                $sampleItem = $vendorItems->first();
                $itemType = ($sampleItem->food_item_id || $sampleItem->food_addon_id) ? 'food' : 'product';
                $payoutConfig = DeliveryPartnerPayout::where('category', $itemType)->where('status', 1)->first() 
                               ?? DeliveryPartnerPayout::where('status', 1)->first();

                // Calculate Total Trip Fee for this vendor segment
                $maxDistance = (float) $vendorItems->max('distance_km') ?? 0;
                $totalTripFee = 0;
                if ($payoutConfig) {
                    $totalTripFee = $maxDistance * (float) $payoutConfig->per_km_extra;
                }

                // Split fee among main items
                $mainItems = $vendorItems->filter(fn($i) => !$i->food_addon_id);
                $mainItemCount = $mainItems->count();
                $effectiveCount = $mainItemCount > 0 ? $mainItemCount : $vendorItems->count();
                $splitFee = $effectiveCount > 0 ? ($totalTripFee / $effectiveCount) : 0;

                foreach ($vendorItems as $item) {
                    $itemFee = ($mainItemCount > 0 && $item->food_addon_id) ? 0 : $splitFee;

                    OrderItemDelivery::updateOrCreate(
                        ['order_item_id' => $item->id],
                        [
                            'order_id' => $order->id,
                            'vendor_id' => $vendorId,
                            'driver_id' => $request->driver_id,
                            'distance_km' => $item->distance_km ?? 0,
                            'delivery_fee' => $itemFee,
                            'status' => 'assigned',
                            'assigned_at' => now()
                        ]
                    );

                    // Also sync the OrderItem's status if needed
                    $item->update(['vendor_order_status' => 'assigned']);
                }
            }

            DB::commit();

            // Firebase Real-time Notification Ping
            try {
                $firebaseUrl = env('FIREBASE_DATABASE_URL');
                $firebaseApiKey = env('FIREBASE_API_KEY');
                if ($firebaseUrl) {
                    $url = rtrim($firebaseUrl, '/') . "/notifications/driver_{$request->driver_id}.json?auth=" . $firebaseApiKey;
                    Http::withOptions(['verify' => false])->patch($url, [
                        'latest_order_id' => $order->id,
                        'order_no' => $order->order_no,
                        'timestamp' => now()->timestamp,
                        'type' => 'new_assignment'
                    ]);
                    Log::info("Admin Firebase Ping Sent Successfully to driver: " . $request->driver_id);
                }
            } catch (\Exception $e) {
                Log::error("Admin Firebase Ping Failed: " . $e->getMessage());
            }

            return back()->with('success', 'Driver assigned successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Admin Driver Assignment Failed: " . $e->getMessage());
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $order = Order::with(['customer', 'address', 'driver'])->findOrFail($id);

        // Conditionally load items based on order type
        if ($order->type === 'food') {
            $order->load(['items' => function($query) {
                $query->with(['foodItem', 'foodVariant.firstImage', 'foodAddon', 'vendor']);
            }]);
        } else {
            $order->load(['items' => function($query) {
                $query->with(['grocery', 'variant.images', 'vendor']);
            }]);
        }

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string'
        ]);

        $order = Order::findOrFail($id);
        $order->order_status = $request->status;
        $order->save();

        return back()->with('success', 'Order status updated successfully!');
    }
}
