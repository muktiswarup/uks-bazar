<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\OrderItemDelivery;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\SMSService;
use App\Services\RazorpayService;
use App\Models\DriverWalletTransaction;
use App\Models\VendorWalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class OrderController extends Controller
{
    /**
     * Update the status of a specific delivery item
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:picked,out_for_delivery,delivered,cancelled',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'otp' => 'nullable|string|size:4',
            'cancel_reason' => 'required_if:status,cancelled|string|nullable',
            'cancel_images' => 'nullable|array|max:5',
            'cancel_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120',
            'cancel_video' => 'nullable|mimes:mp4,mov,ogg,qt|max:20480'
        ]);

        $driver = Auth::guard('driver')->user();
        $baseDelivery = OrderItemDelivery::with('order.customer')->where('driver_id', $driver->id)->findOrFail($id);

        // Find all related items in this group that need status update
        $relatedDeliveries = OrderItemDelivery::with([
                'orderItem.grocery', 
                'orderItem.foodItem', 
                'orderItem.foodAddon'
            ])
            ->where('driver_id', $driver->id)
            ->where('vendor_id', $baseDelivery->vendor_id)
            ->where('order_id', $baseDelivery->order_id)
            ->whereNotIn('status', ['delivered', 'cancelled'])
            ->get();

        if ($request->status === 'cancelled') {
            $requiresMedia = false;
            foreach ($relatedDeliveries as $delivery) {
                if (($delivery->orderItem?->variant?->is_open_box == 1) || ($delivery->orderItem?->grocery?->open_box_allowed == 1)) {
                    $requiresMedia = true;
                    break;
                }
            }

            if ($requiresMedia) {
                if (!$request->hasFile('cancel_images') || count($request->file('cancel_images')) === 0) {
                    return response()->json([
                        'status' => false,
                        'message' => 'This is an Open Box package. Evidence images are mandatory to cancel.'
                    ], 422);
                }
                if (!$request->hasFile('cancel_video')) {
                    return response()->json([
                        'status' => false,
                        'message' => 'This is an Open Box package. An evidence video is mandatory to cancel.'
                    ], 422);
                }
            }
        }

        DB::beginTransaction();
        try {
            $status = $request->status;
            
            // Handle OTP verification once for the whole group
            if ($status === 'delivered') {
                $savedOtp = Cache::get('delivery_otp_group_' . $baseDelivery->order_id . '_' . $baseDelivery->vendor_id);
                if (!$savedOtp || $request->otp != $savedOtp) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Invalid or expired delivery code. Please verify with the customer.'
                    ], 422);
                }
                Cache::forget('delivery_otp_group_' . $baseDelivery->order_id . '_' . $baseDelivery->vendor_id);
            }

            // Handle OTP generation once for the whole group
            if ($status === 'out_for_delivery') {
                $otp = rand(1000, 9999);
                Cache::put('delivery_otp_group_' . $baseDelivery->order_id . '_' . $baseDelivery->vendor_id, $otp, now()->addHours(24));
                
                $customerPhone = $baseDelivery->order->customer->phone ?? null;
                if ($customerPhone) {
                    $smsService = new SMSService();
                    $smsService->sendOtp($customerPhone, $otp);
                }
            }

            foreach ($relatedDeliveries as $delivery) {
                $updateData = ['status' => $status];

                if ($status === 'picked') {
                    $updateData['picked_at'] = now();
                } elseif ($status === 'out_for_delivery') {
                    $updateData['out_for_delivery_at'] = now();
                } elseif ($status === 'delivered') {
                    $updateData['delivered_at'] = now();
                    $updateData['payment_status'] = 'paid';

                    // Credit Wallet for EACH product item separately for audit
                    $earningAmount = $delivery->delivery_fee;
                    $driver->increment('wallet_balance', $earningAmount);

                    DriverWalletTransaction::create([
                        'driver_id' => $driver->id,
                        'amount' => $earningAmount,
                        'type' => 'credit',
                        'category' => 'earning',
                        'status' => 'completed',
                        'description' => 'Delivery Earning: ' . ($delivery->orderItem?->grocery?->product_name ?? ($delivery->orderItem?->foodItem?->name ?? 'Product')) . ' (#ID: ' . $delivery->id . ')',
                    ]);

                    // Vendor Payout Logic (Profit Separation)
                    $price = (float)($delivery->orderItem?->price ?? 0);
                    $profit = (float)($delivery->orderItem?->profit_amount ?? 0);
                    $quantity = (int)($delivery->orderItem?->quantity ?? 1);
                    
                    $vendorAmount = ($price - $profit) * $quantity;

                    if ($vendorAmount > 0 && $delivery->vendor) {
                        $delivery->vendor->increment('wallet_balance', $vendorAmount);

                        $isFree = (bool)($delivery->orderItem?->is_free_item ?? false);
                        $productName = $delivery->orderItem?->grocery?->product_name ?? ($delivery->orderItem?->foodItem?->name ?? 'Product');
                        $description = $isFree 
                            ? 'Free Gift Compensation: ' . $productName 
                            : 'Sale Earning (Base Amt): ' . $productName;

                        VendorWalletTransaction::create([
                            'vendor_id' => $delivery->vendor_id,
                            'amount' => $vendorAmount,
                            'type' => 'credit',
                            'category' => 'earning',
                            'status' => 'completed',
                            'description' => $description . ' (#ID: ' . $delivery->id . ')',
                        ]);
                    }
                } elseif ($status === 'cancelled') {
                    $updateData['cancelled_at'] = now();
                    $updateData['cancelled_by'] = 'driver';
                    $updateData['cancel_reason'] = $request->cancel_reason;
                    
                    // Handle file uploads once for the first item (or store identically for all items in group)
                    if ($request->hasFile('cancel_images')) {
                        $updateData['cancel_images'] = \App\Helpers\Helper::uploadMultipleImages($request->file('cancel_images'), 'deliveries/cancel_images');
                    }
                    if ($request->hasFile('cancel_video')) {
                        $updateData['cancel_video'] = \App\Helpers\Helper::uploadVideo($request->file('cancel_video'), 'deliveries/cancel_videos');
                    }
                }

                $delivery->update($updateData);

                // Sync with individual Order Items
                $this->syncOrderItemStatus($delivery);
            }

            // Capture location if provided
            if (($status === 'out_for_delivery') && $request->latitude && $request->longitude) {
                $driver->update([
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude
                ]);
            }

            // Sync main Order status for all actions
            $this->syncMainOrderStatus($baseDelivery->order_id);

            DB::commit();

            $message = 'Deliveries updated to ' . str_ireplace('_', ' ', $status);
            if ($status === 'out_for_delivery') {
                $message .= '. Delivery code has been sent to the customer.';
            }

            return response()->json([
                'status' => true,
                'message' => $message,
                'next_status' => $this->getNextStatus($status)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Failed to update status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Keep OrderItem's vendor_order_status in sync with the delivery record
     */
    protected function syncOrderItemStatus($delivery)
    {
        OrderItem::where('id', $delivery->order_item_id)->update([
            'vendor_order_status' => $delivery->status
        ]);
    }

    /**
     * Synchronize main Order status based on individual item deliveries
     */
    protected function syncMainOrderStatus($orderId)
    {
        $order = Order::with('itemDeliveries')->find($orderId);
        if (!$order) return;

        $totalItems = $order->itemDeliveries()->count();
        $deliveredItems = $order->itemDeliveries()->where('status', 'delivered')->count();
        $cancelledItems = $order->itemDeliveries()->where('status', 'cancelled')->count();
        $outForDeliveryItems = $order->itemDeliveries()->where('status', 'out_for_delivery')->count();
        $pickedItems = $order->itemDeliveries()->where('status', 'picked')->count();

        if ($totalItems > 0 && $deliveredItems === $totalItems) {
            $order->update(['order_status' => 'delivered']);
        } elseif ($totalItems > 0 && $cancelledItems === $totalItems) {
            $order->update(['order_status' => 'cancelled']);
        } elseif ($totalItems > 0 && ($deliveredItems + $cancelledItems) === $totalItems) {
            // Mixed delivered/cancelled items, let's mark the whole order as completed/delivered partially
            $order->update(['order_status' => 'delivered']); 
        } elseif ($outForDeliveryItems > 0) {
            $order->update(['order_status' => 'out_for_delivery']);
        } elseif ($pickedItems > 0) {
            $order->update(['order_status' => 'shipped']); // Maps to "Picked Up" by driver
        }
    }

    public function initiateOnlinePayment(Request $request, $id)
    {
        try {
            $driver = Auth::guard('driver')->user();
            $delivery = OrderItemDelivery::with('order.customer')->where('driver_id', $driver->id)->findOrFail($id);
            $order = $delivery->order;

            if ($order->payment_method !== 'cod' && $delivery->payment_status === 'paid') {
                return response()->json([
                    'status' => false,
                    'message' => 'This order is already paid or not a COD order.'
                ], 400);
            }

            $razorpayService = new RazorpayService();
            $qrCode = $razorpayService->createUpiQr($order, $order->total_amount);

            if (!$qrCode) {
                return response()->json([
                    'status' => false,
                    'message' => 'Failed to create Razorpay UPI QR.'
                ], 500);
            }

            // Save the QR ID in payment_reference for tracking
            $delivery->update([
                'payment_reference' => $qrCode->id
            ]);

            return response()->json([
                'status' => true,
                'message' => 'UPI QR generated successfully.',
                'image_url' => $qrCode->image_url,
                'qr_code_id' => $qrCode->id,
                'amount' => $order->total_amount
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkPaymentStatus($id)
    {
        try {
            $driver = Auth::guard('driver')->user();
            $delivery = OrderItemDelivery::where('driver_id', $driver->id)->findOrFail($id);

            if (!$delivery->payment_reference) {
                return response()->json(['status' => false, 'message' => 'No payment record found for this delivery.'], 400);
            }

            $razorpayService = new RazorpayService();
            $qrStatus = $razorpayService->getQrStatus($delivery->payment_reference);

            // For single_use QR, 'closed' status usually means payment received
            if ($qrStatus === 'closed') {
                // Update all items in this vendor-order group to paid
                OrderItemDelivery::where('driver_id', $driver->id)
                    ->where('vendor_id', $delivery->vendor_id)
                    ->where('order_id', $delivery->order_id)
                    ->update(['payment_status' => 'paid']);

                return response()->json([
                    'status' => true,
                    'message' => 'Payment verified successfully for all items in this group!',
                    'payment_status' => 'paid'
                ]);
            }

            return response()->json([
                'status' => false,
                'message' => 'Payment status: ' . ($qrStatus ?: 'pending'),
                'payment_status' => $qrStatus ?: 'pending'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Verification failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper to determine what the next button should be in the UI
     */
    protected function getNextStatus($currentStatus)
    {
        $map = [
            'assigned' => 'picked',
            'picked' => 'out_for_delivery',
            'out_for_delivery' => 'delivered',
        ];

        return $map[$currentStatus] ?? null;
    }
}
