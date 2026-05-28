<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Driver;
use App\Models\OrderItemDelivery;
use App\Models\DeliveryPartnerPayout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Log;

class OrderController extends Controller
{
    public function index()
    {
        $vendorId = auth('vendor')->id();

        // Get orders that have items belonging to this vendor
        $orders = Order::whereHas('items', function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId);
        })
        ->with(['customer', 'address', 'payment', 'driver', 'items' => function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId)->with(['grocery', 'foodItem', 'foodAddon']);
        }])
        ->latest()
        ->paginate(10);

        $vendor = auth('vendor')->user();
        
        // Fetch active drivers for assignment (if vendor has permission)
        $drivers = $vendor->can_assign_driver ? Driver::where('status', 1)->get() : collect();

        return view('vendor.orders.index', compact('orders', 'drivers', 'vendor'));
    }

    public function show($id)
    {
        $vendorId = auth('vendor')->id();

        $order = Order::whereHas('items', function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId);
        })
        ->with(['customer', 'address', 'payment', 'driver', 'items' => function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId)->with(['grocery', 'variant', 'foodItem', 'foodVariant', 'foodAddon']);
        }])
        ->findOrFail($id);

        $vendor = auth('vendor')->user();

        return view('vendor.orders.show', compact('order', 'vendor'));
    }

    public function assignDriver(Request $request, $id)
    {
        Log::info("assigndriver called");
        $request->validate([
            'driver_id' => 'required|exists:drivers,id'
        ]);

        $vendor = auth('vendor')->user();
        $vendorId = $vendor->id;

        if (!$vendor->can_assign_driver) {
            return back()->with('error', 'You do not have permission to assign drivers. Please contact admin.');
        }

        $order = Order::whereHas('items', function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId);
        })->findOrFail($id);

        DB::beginTransaction();
        try {
            $order->driver_id = $request->driver_id;
            $order->save();

            // Record assignment in OrderItemDelivery for each of this vendor's items
            $vendorItems = OrderItem::where('order_id', $order->id)
                ->where('vendor_id', $vendorId)
                ->get();

            // Get delivery payout configuration based on item type
            $sampleItem = $vendorItems->first();
            $itemType = ($sampleItem->food_item_id || $sampleItem->food_addon_id) ? 'food' : 'product';
            $payoutConfig = DeliveryPartnerPayout::where('category', $itemType)->where('status', 1)->first() 
                           ?? DeliveryPartnerPayout::where('status', 1)->first();

            // Calculate Total Trip Fee for this assignment group (KM-only for drivers)
            $maxDistance = (float) $vendorItems->max('distance_km') ?? 0;
            $totalTripFee = 0;
            if ($payoutConfig) {
                // Driver only gets paid as per KM (per_km_extra field)
                // Base payout is reserved for customer billing only.
                $totalTripFee = $maxDistance * (float) $payoutConfig->per_km_extra;
            }

            // Determine itemCount excluding addons for fee splitting
            $mainItems = $vendorItems->filter(function($item) {
                return !$item->food_addon_id;
            });
            
            $mainItemCount = $mainItems->count();
            // If there's at least one main item, split among them. 
            // If ONLY addons are present, split among all items.
            $effectiveCount = $mainItemCount > 0 ? $mainItemCount : $vendorItems->count();
            $splitFee = $effectiveCount > 0 ? ($totalTripFee / $effectiveCount) : 0;

            foreach ($vendorItems as $item) {
                // If we have main items, addons get 0. Otherwise they get the split fee.
                $itemFee = ($mainItemCount > 0 && $item->food_addon_id) ? 0 : $splitFee;

                $orderitem= OrderItemDelivery::updateOrCreate(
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

                // Sync the OrderItem's status for the driver app and tracking
                $item->update(['vendor_order_status' => 'assigned']);

                Log::info("OrderItemDelivery updated successfully: " . $orderitem->id);
            }

            DB::commit();

            // Firebase Real-time Notification Ping
            try {
                $firebaseUrl = env('FIREBASE_DATABASE_URL');
                $firebaseApiKey = env('FIREBASE_API_KEY');
                if ($firebaseUrl) {
                    $url = rtrim($firebaseUrl, '/') . "/notifications/driver_{$request->driver_id}.json?auth=" . $firebaseApiKey;
                    $response = \Illuminate\Support\Facades\Http::withOptions([
                        'verify' => false,
                    ])->patch($url, [
                        'latest_order_id' => $order->id,
                        'order_no' => $order->order_no,
                        'timestamp' => now()->timestamp,
                        'type' => 'new_assignment'
                    ]);
                    
                    if (!$response->successful()) {
                        \Illuminate\Support\Facades\Log::warning("Firebase Ping Rejected: " . $response->status() . " - " . $response->body());
                    } else {
                        \Illuminate\Support\Facades\Log::info("Firebase Ping Sent Successfully to driver: " . $request->driver_id);
                    }
                }
            } catch (\Exception $e) {
                // Log error but don't break the flow
                \Illuminate\Support\Facades\Log::error("Firebase Ping Failed: " . $e->getMessage());
            }

            return back()->with('success', 'Driver assigned successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string'
        ]);

        $vendorId = auth('vendor')->id();
        $order = Order::whereHas('items', function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId);
        })->findOrFail($id);

        $order->order_status = $request->status;
        $order->save();

        return back()->with('success', 'Order status updated successfully!');
    }

    public function completeOrders()
    {
        $vendorId = auth('vendor')->id();

        // Get only completed/delivered orders belonging to this vendor
        $orders = Order::whereHas('items', function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId);
        })
        ->whereIn('order_status', ['delivered', 'completed'])
        ->with(['customer', 'address', 'payment', 'driver', 'items' => function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId)->with(['grocery', 'foodItem', 'foodAddon']);
        }])
        ->latest()
        ->paginate(10);

        return view('vendor.orders.complete', compact('orders'));
    }
}
