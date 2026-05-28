<?php

namespace App\Http\Controllers\UserApi;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItemDelivery;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    /**
     * Get live tracking data for a specific order
     */
    public function trackOrder($orderNo, Request $request)
    {
        try {
            $customer = $request->user();

            // Find the order by order_no or ID
            $order = Order::with(['address', 'items.delivery.driver', 'items.vendor'])
                ->where('customer_id', $customer->id)
                ->where(function ($q) use ($orderNo) {
                    $q->where('order_no', $orderNo)->orWhere('id', $orderNo);
                })
                ->first();

            if (!$order) {
                return response()->json([
                    'status' => false,
                    'message' => 'Order not found'
                ], 404);
            }

            // Get all unique vendors and drivers for this order
            $trackingItems = [];
            foreach ($order->items as $item) {
                if ($item->delivery) {
                    $trackingItems[] = [
                        'item_id' => $item->id,
                        'product_name' => $item->grocery->product_name ?? 'Item',
                        'status' => $item->delivery->status,
                        'driver' => $item->delivery->driver ? [
                            'name' => $item->delivery->driver->name,
                            'contact' => $item->delivery->driver->contact,
                            'latitude' => $item->delivery->driver->latitude,
                            'longitude' => $item->delivery->driver->longitude,
                        ] : null,
                        'vendor' => $item->vendor ? [
                            'shop_name' => $item->vendor->shop,
                            'latitude' => $item->vendor->latitude,
                            'longitude' => $item->vendor->longitude,
                            'address' => $item->vendor->address
                        ] : null
                    ];
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'Tracking data fetched',
                'data' => [
                    'order_no' => $order->order_no,
                    'order_status' => $order->order_status,
                    'destination' => [
                        'latitude' => $order->address->latitude,
                        'longitude' => $order->address->longitude,
                        'address' => $order->address->street_address
                    ],
                    'tracking_details' => $trackingItems
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch tracking data: ' . $e->getMessage()
            ], 500);
        }
    }
}
