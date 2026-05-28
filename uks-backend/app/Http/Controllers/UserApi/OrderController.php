<?php

namespace App\Http\Controllers\UserApi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Exception;
use Razorpay\Api\Api;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Cart;
use App\Models\Address;
use App\Models\ProductOffer;
use App\Models\GroceryVariant;
use App\Models\Vendor;
use App\Models\Grocery;
use App\Models\DeliveryFeeSlab;
use App\Models\OrderItemDelivery;
use App\Notifications\Vendor\NewOrderNotification;
use App\Models\CustomerActivity;
use App\Models\FoodItem;

class OrderController extends Controller
{
    /**
     * Step 1: Place Order Logic (Handles COD & Initiates Razorpay)
     */
    public function placeOrder(Request $request)
    {

        try {
            $customer = $request->user();
            if (!$customer) {
                return response()->json(['status' => false, 'message' => 'User not authenticated.'], 401);
            }

            // 1. Validation
            $request->validate([
                'address_id' => 'required|exists:addresses,id',
                'payment_method' => 'required|in:cod,razorpay',
                'type' => 'required|in:ecommerce,food'
            ]);

            // 2. Security: Ensure the address belongs to the user
            $address = Address::where('id', $request->address_id)
                ->where('customer_id', $customer->id)
                ->first();

            if (!$address) {
                return response()->json(['status' => false, 'message' => 'Invalid delivery address.'], 403);
            }

            // 3. Get Filtered Cart Items using categorical 'type' column
            $cartQuery = Cart::with(['grocery.vendor', 'variant', 'foodItem.vendor', 'foodVariant', 'foodAddon.vendor'])
                ->where('customer_id', $customer->id)
                ->where('type', $request->type);

            $cartItems = $cartQuery->get();

            if ($cartItems->isEmpty()) {
                return response()->json(['status' => false, 'message' => 'Cart is empty'], 400);
            }

            DB::beginTransaction();
            // 4. Calculate Totals based on current selling price in cart
            $subTotal = $cartItems->sum('total_price');
            $deliveryCharge = $this->getDeliveryChargeForCart($address, $cartItems);
            $discountAmount = 0;
            $totalAmount = ($subTotal + $deliveryCharge) - $discountAmount;

            // dd($address);

            // 6. Create Order Record
            $orderNo = 'ORD' . date('YmdHis') . rand(10, 99);
            $order = Order::create([
                'order_no' => $orderNo,
                'customer_id' => $customer->id,
                'address_id' => $request->address_id,
                'sub_total' => $subTotal,
                'delivery_charge' => $deliveryCharge,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'order_status' => ($request->payment_method == 'cod') ? 'placed' : 'pending_payment',
                'type' => $request->type
            ]);

            // 7. Insert Order Items with proper financial snapshots
            foreach ($cartItems as $cart) {
                $vendorId = null;
                $profitAmount = 0;
                $itemDistance = 0;
                $vendorLocation = null;

                if ($cart->grocery_id) {
                    $grocery = $cart->grocery;
                    $vendorId = $grocery->vendor_id;
                    $profitAmount = (float)($grocery->admin_profit_percent ?? 0) * $cart->quantity;
                    $vendorLocation = $grocery->vendor;
                } elseif ($cart->food_item_id) {
                    $foodItem = $cart->foodItem;
                    $vendorId = $foodItem->vendor_id;
                    $profitAmount = (float)($foodItem->admin_profit_percent ?? 0) * $cart->quantity;
                    $vendorLocation = $foodItem->vendor;
                } elseif ($cart->food_addon_id) {
                    $foodAddon = $cart->foodAddon;
                    $vendorId = $foodAddon->vendor_id;
                    $profitAmount = 0; // Addons currently have 0 admin profit as per requirements
                    $vendorLocation = $foodAddon->vendor;
                }

                // Calculate distance snapshot for this item
                if ($address->latitude && $address->longitude && $vendorLocation) {
                    $itemDistance = $this->calculateDistance(
                        $address->latitude,
                        $address->longitude,
                        $vendorLocation->latitude,
                        $vendorLocation->longitude
                    );
                }

                OrderItem::create([
                    'order_id'      => $order->id,
                    'grocery_id'    => $cart->grocery_id ?: null,
                    'food_item_id'  => $cart->food_item_id ?: null,
                    'food_addon_id' => $cart->food_addon_id ?: null,
                    'variant_id'    => (!$cart->food_addon_id) ? $cart->variant_id : null,
                    'vendor_id'     => $vendorId,
                    'quantity'      => $cart->quantity,
                    'price'         => $cart->price,
                    'total_price'   => $cart->total_price,
                    'profit_amount' => $profitAmount,
                    'distance_km'   => $itemDistance,
                    'is_free_item'  => 0,
                    'type'          => $request->type
                ]);

                // Manage Stock for Ecommerce
                if ($cart->grocery_id && $cart->variant_id) {
                    $variant = GroceryVariant::find($cart->variant_id);
                    if ($variant && $variant->stock !== null) {
                        $variant->stock = max(0, $variant->stock - $cart->quantity);
                        if ($variant->stock <= 0) {
                            $variant->available = 'Out of Stock';
                        }
                        $variant->save();
                    }
                }
            }

            // 8. Add Free Items (if eligible)
            if ($request->type === 'ecommerce') {
                // Group ecommerce items by category and calculate subtotals
                $categoryTotals = $cartItems->filter(function($cart) {
                    return $cart->grocery_id;
                })->groupBy(function($cart) {
                    return $cart->grocery->category_id;
                })->map(function($items) {
                    return $items->sum('total_price');
                });

                foreach ($categoryTotals as $categoryId => $subtotal) {
                    $offer = ProductOffer::where('status', 1)
                        ->where('grocery_cat_id', $categoryId)
                        ->where('min_amount', '<=', $subtotal)
                        ->orderByDesc('min_amount')
                        ->first();

                    if ($offer) {
                        $freeVariant = GroceryVariant::with('grocery')->find($offer->free_variant_id);
                        if ($freeVariant) {
                            $freeProductPrice = (float)($freeVariant->price ?? 0);
                            $adminProfit = (float)($freeVariant->grocery->admin_profit_percent ?? 0);
                            $vendorPayout = ($freeProductPrice - $adminProfit) * $offer->free_quantity;

                            OrderItem::create([
                                'order_id'      => $order->id,
                                'grocery_id'    => $offer->free_grocery_id,
                                'variant_id'    => $offer->free_variant_id,
                                'vendor_id'     => $freeVariant->grocery->vendor_id,
                                'quantity'      => $offer->free_quantity,
                                'price'         => 0,
                                'total_price'   => 0,
                                'profit_amount' => -$vendorPayout,
                                'is_free_item'  => 1,
                                'type'          => 'ecommerce'
                            ]);

                            // Manage Stock for Free Item
                            if ($freeVariant->stock !== null) {
                                $freeVariant->stock = max(0, $freeVariant->stock - $offer->free_quantity);
                                if ($freeVariant->stock <= 0) {
                                    $freeVariant->available = 'Out of Stock';
                                }
                                $freeVariant->save();
                            }
                        }
                    }
                }

                // General offer check (no specific category)
                $ecommerceTotal = $categoryTotals->sum();
                $generalOffer = ProductOffer::where('status', 1)
                    ->whereNull('grocery_cat_id')
                    ->where('min_amount', '<=', $ecommerceTotal)
                    ->orderByDesc('min_amount')
                    ->first();

                if ($generalOffer) {
                    $freeVariant = GroceryVariant::with('grocery')->find($generalOffer->free_variant_id);
                    if ($freeVariant) {
                        $freeProductPrice = (float)($freeVariant->price ?? 0);
                        $adminProfit = (float)($freeVariant->grocery->admin_profit_percent ?? 0);
                        $vendorPayout = ($freeProductPrice - $adminProfit) * $generalOffer->free_quantity;

                        OrderItem::create([
                            'order_id'      => $order->id,
                            'grocery_id'    => $generalOffer->free_grocery_id,
                            'variant_id'    => $generalOffer->free_variant_id,
                            'vendor_id'     => $freeVariant->grocery->vendor_id,
                            'quantity'      => $generalOffer->free_quantity,
                            'price'         => 0,
                            'total_price'   => 0,
                            'profit_amount' => -$vendorPayout,
                            'is_free_item'  => 1,
                            'type'          => 'ecommerce'
                        ]);

                        // Manage Stock for Free Item
                        if ($freeVariant->stock !== null) {
                            $freeVariant->stock = max(0, $freeVariant->stock - $generalOffer->free_quantity);
                            if ($freeVariant->stock <= 0) {
                                $freeVariant->available = 'Out of Stock';
                            }
                            $freeVariant->save();
                        }
                    }
                }
            }

            // 9. Razorpay Integration Logic
            $razorpayOrderId = null;
            if ($request->payment_method == 'razorpay') {
                $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

                $razorOrder = $api->order->create([
                    'receipt' => (string) $order->id,
                    'amount' => $totalAmount * 100, // Amount in paise
                    'currency' => 'INR',
                    'payment_capture' => 1
                ]);
                $razorpayOrderId = $razorOrder['id'];
            }

            // 10. Create Payment Record
            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'amount' => $totalAmount,
                'payment_gateway' => ($request->payment_method == 'razorpay') ? 'razorpay' : null,
                'razorpay_order_id' => $razorpayOrderId,
            ]);

            // 11. Clear only the items that were ordered
            Cart::whereIn('id', $cartItems->pluck('id'))->delete();

            DB::commit();

            // Notify Vendors for COD orders
            if ($request->payment_method == 'cod') {
                $this->notifyVendors($order->id);
                $this->logPurchaseActivity($order->id);
            }

            return response()->json([
                'status' => true,
                'message' => 'Order initiated successfully',
                'order_id' => $order->id,
                'order_no' => $order->order_no,
                'payment_method' => $request->payment_method,
                'razorpay_order_id' => $razorpayOrderId, // Frontend uses this to open Razorpay UI
                'sub_total' => $subTotal,
                'delivery_charge' => $deliveryCharge,
                'total_amount' => $totalAmount
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Order failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function buyNow(Request $request)
    {
        try {
            $customer = $request->user();
            if (!$customer) {
                return response()->json(['status' => false, 'message' => 'User not authenticated.'], 401);
            }

            $request->validate([
                'address_id' => 'required|exists:addresses,id',
                'payment_method' => 'required|in:cod,razorpay',
                'type' => 'required|in:ecommerce,food',
                'quantity' => 'required|numeric|min:1',
            ]);

            $address = Address::where('id', $request->address_id)
                ->where('customer_id', $customer->id)
                ->first();

            if (!$address) {
                return response()->json(['status' => false, 'message' => 'Invalid delivery address.'], 403);
            }

            DB::beginTransaction();

            $mockCart = new \stdClass();
            $mockCart->quantity = $request->quantity;
            
            $vendorId = null;
            $vendorLocation = null;
            $price = 0;
            $profitAmount = 0;

            if ($request->type === 'ecommerce') {
                $request->validate([
                    'grocery_id' => 'required|exists:groceries,id',
                    'variant_id' => 'required|exists:grocery_variants,id'
                ]);

                $grocery = Grocery::with('vendor')->find($request->grocery_id);
                $variant = GroceryVariant::find($request->variant_id);

                if (!$grocery || !$variant) {
                    return response()->json(['status' => false, 'message' => 'Invalid product.'], 400);
                }

                $price = $variant->selling_price;
                $vendorId = $grocery->vendor_id;
                $vendorLocation = $grocery->vendor;
                $profitAmount = (float)($grocery->admin_profit_percent ?? 0) * $request->quantity;
                
                $mockCart->grocery_id = $request->grocery_id;
                $mockCart->food_item_id = null;
                $mockCart->food_addon_id = null;
                $mockCart->grocery = $grocery;
            } else {
                $request->validate([
                    'food_item_id' => 'required|exists:food_items,id'
                ]);

                $foodItem = FoodItem::with('vendor')->find($request->food_item_id);
                if (!$foodItem) {
                    return response()->json(['status' => false, 'message' => 'Invalid food item.'], 400);
                }

                $price = $foodItem->price; 
                $vendorId = $foodItem->vendor_id;
                $vendorLocation = $foodItem->vendor;
                $profitAmount = (float)($foodItem->admin_profit_percent ?? 0) * $request->quantity;

                $mockCart->grocery_id = null;
                $mockCart->food_item_id = $request->food_item_id;
                $mockCart->food_addon_id = null;
                $mockCart->foodItem = $foodItem;
            }

            $subTotal = $price * $request->quantity;
            $mockCart->total_price = $subTotal;

            $cartCollection = collect([$mockCart]);
            
            // Calculate delivery
            $deliveryCharge = $this->getDeliveryChargeForCart($address, $cartCollection);
            $totalAmount = $subTotal + $deliveryCharge;

            $orderNo = 'ORD' . date('YmdHis') . rand(10, 99);
            $order = Order::create([
                'order_no' => $orderNo,
                'customer_id' => $customer->id,
                'address_id' => $request->address_id,
                'sub_total' => $subTotal,
                'delivery_charge' => $deliveryCharge,
                'discount_amount' => 0,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'order_status' => ($request->payment_method == 'cod') ? 'placed' : 'pending_payment',
                'type' => $request->type
            ]);

            // Item Distance
            $itemDistance = 0;
            if ($address->latitude && $address->longitude && $vendorLocation) {
                $itemDistance = $this->calculateDistance(
                    $address->latitude,
                    $address->longitude,
                    $vendorLocation->latitude,
                    $vendorLocation->longitude
                );
            }

            OrderItem::create([
                'order_id'      => $order->id,
                'grocery_id'    => $request->type === 'ecommerce' ? $request->grocery_id : null,
                'food_item_id'  => $request->type === 'food' ? $request->food_item_id : null,
                'variant_id'    => $request->type === 'ecommerce' ? $request->variant_id : null,
                'vendor_id'     => $vendorId,
                'quantity'      => $request->quantity,
                'price'         => $price,
                'total_price'   => $subTotal,
                'profit_amount' => $profitAmount,
                'distance_km'   => $itemDistance,
                'is_free_item'  => 0,
                'type'          => $request->type
            ]);

            if ($request->type === 'ecommerce') {
                $variant = GroceryVariant::find($request->variant_id);
                if ($variant && $variant->stock !== null) {
                    $variant->stock = max(0, $variant->stock - $request->quantity);
                    if ($variant->stock <= 0) {
                        $variant->available = 'Out of Stock';
                    }
                    $variant->save();
                }
            }

            $razorpayOrderId = null;
            if ($request->payment_method == 'razorpay') {
                $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

                $razorOrder = $api->order->create([
                    'receipt' => (string) $order->id,
                    'amount' => $totalAmount * 100,
                    'currency' => 'INR',
                    'payment_capture' => 1
                ]);

                $razorpayOrderId = $razorOrder['id'];
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'amount' => $totalAmount,
                'payment_gateway' => ($request->payment_method == 'razorpay') ? 'razorpay' : null,
                'razorpay_order_id' => $razorpayOrderId,
            ]);

            DB::commit();

            if ($request->payment_method == 'cod') {
                $this->notifyVendors($order->id);
                $this->logPurchaseActivity($order->id);
            }

            return response()->json([
                'status' => true,
                'message' => 'Order initiated successfully',
                'order_id' => $order->id,
                'order_no' => $order->order_no,
                'payment_method' => $request->payment_method,
                'razorpay_order_id' => $razorpayOrderId,
                'sub_total' => $subTotal,
                'delivery_charge' => $deliveryCharge,
                'total_amount' => $totalAmount
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Failed to initiate order: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Step 2: Verify Razorpay Payment (Call this after mobile/web payment is done)
     */
    public function verifyPayment(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        try {
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

            // Verify the signature to prevent tampering
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ];

            $api->utility->verifyPaymentSignature($attributes);

            // Payment Successful: Update Order and Payment status
            DB::transaction(function () use ($request) {
                Order::where('id', $request->order_id)->update([
                    'order_status' => 'placed'
                ]);

                Payment::where('order_id', $request->order_id)->update([
                    'payment_status' => 'success',
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature' => $request->razorpay_signature,
                    'payment_response' => json_encode($request->all()),
                ]);
            });

            // Notify Vendors after successful payment
            $this->notifyVendors($request->order_id);
            $this->logPurchaseActivity($request->order_id);

            return response()->json([
                'status' => true,
                'message' => 'Payment verified successfully and order confirmed.'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Signature verification failed: ' . $e->getMessage()
            ], 400);
        }
    }

    public function getDeliveryChargeAsPerProduct(Request $request)
    {
        $request->validate([
            'grocery_id' => 'required_without:food_item_id',
            'food_item_id' => 'required_without:grocery_id',
            'address_id' => 'required|exists:addresses,id',
            'type'       => 'nullable|string|in:ecommerce,food'
        ]);

        try {

            $type = $request->input('type', 'ecommerce');

            $customer = $request->user();
            if (!$customer) {
                return response()->json(['status' => false, 'message' => 'User not authenticated'], 401);
            }

            // 1. Get Address
            $address = Address::where('id', $request->address_id)
                ->where('customer_id', $customer->id)
                ->first();

            if (!$address || !$address->latitude || !$address->longitude) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid delivery address or missing coordinates.'
                ], 422);
            }

            // 2. Get Product and Vendor
            if ($type === 'food') {
                $product = FoodItem::with('vendor')->find($request->food_item_id);
            } else {
                $product = Grocery::with('vendor')->find($request->grocery_id);
            }

            if (!$product || !$product->vendor || !$product->vendor->latitude || !$product->vendor->longitude) {
                return response()->json([
                    'status' => false,
                    'message' => 'Vendor location not found for this product.'
                ], 422);
            }

            // 3. Calculate distance
            $distance = $this->calculateDistance(
                $address->latitude,
                $address->longitude,
                $product->vendor->latitude,
                $product->vendor->longitude
            );

            // 4. Find matching slab (Using 'product' as default category for groceries)
            $slab = DeliveryFeeSlab::where('status', 1)
                ->where('category', 'product')
                ->where('min_distance_km', '<=', $distance)
                ->where('max_distance_km', '>', $distance)
                ->first();

            $slabFee = $slab ? (float) $slab->fee_amount : 0;
            // Admin profit or extra delivery charge might vary, but for now using delivery_charge field if it exists
            $baseCharge = (float) ($product->delivery_charge ?? 0);

            $totalDeliveryCharge = $slabFee + $baseCharge;

            return response()->json([
                'status' => true,
                'distance_km' => round($distance, 2),
                'slab_fee' => $slabFee,
                'grocery_base_fee' => $baseCharge,
                'total_delivery_charge' => $totalDeliveryCharge,
                'message' => 'Delivery charge calculated successfully'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Calculation failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getCartDeliveryCharge(Request $request)
    {
        try {
            $request->validate([
                'address_id' => 'required|exists:addresses,id',
                'type' => 'required|in:ecommerce,food'
            ]);

            $customer = $request->user();
            if (!$customer) {
                return response()->json(['status' => false, 'message' => 'User not authenticated'], 401);
            }

            // 1. Get Address
            $address = Address::where('id', $request->address_id)
                ->where('customer_id', $customer->id)
                ->first();

            if (!$address || !$address->latitude || !$address->longitude) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid delivery address or missing coordinates.'
                ], 422);
            }

            // 2. Get Filtered Cart Items
            $cartItems = Cart::with(['grocery.vendor', 'foodItem.vendor', 'foodAddon.vendor'])
                ->where('customer_id', $customer->id)
                ->where('type', $request->type)
                ->get();

            if ($cartItems->isEmpty()) {
                return response()->json([
                    'status' => true,
                    'total_delivery_charge' => 0,
                    'message' => 'Cart is empty'
                ]);
            }

            $individualCharges = [];
            $vendorDistances = [];

            foreach ($cartItems as $item) {
                $product = $item->grocery ?? $item->foodItem ?? $item->foodAddon;
                
                // Don't count delivery charges for addons
                if ($item->food_addon_id) {
                    continue;
                }

                $vendor = $product->vendor ?? null;

                if (!$vendor || !$vendor->latitude || !$vendor->longitude) {
                    $individualCharges[] = (float)($product->delivery_charge ?? 0);
                    continue;
                }

                $vendorId = $vendor->id;
                if (!isset($vendorDistances[$vendorId])) {
                    $vendorDistances[$vendorId] = $this->calculateDistance(
                        $address->latitude,
                        $address->longitude,
                        $vendor->latitude,
                        $vendor->longitude
                    );
                }
                $distance = $vendorDistances[$vendorId];

                $slab = DeliveryFeeSlab::where('status', 1)
                    ->where('category', 'product')
                    ->where('min_distance_km', '<=', $distance)
                    ->where('max_distance_km', '>', $distance)
                    ->first();

                $slabFee = $slab ? (float)$slab->fee_amount : 0;
                $baseCharge = (float)($product->delivery_charge ?? 0);
                
                $individualCharges[] = $slabFee + $baseCharge;
            }

            // 4. Get the Highest Charge
            $maxDeliveryCharge = !empty($individualCharges) ? max($individualCharges) : 0;

            return response()->json([
                'status' => true,
                'total_delivery_charge' => $maxDeliveryCharge,
                'breakdown' => $individualCharges,
                'message' => 'Cart delivery charge calculated successfully'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Calculation failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper: Haversine distance formula
     */
    private function haversine($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c;

        return $distance;
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        try {
            // Using Laravel Http facade with SSL verification disabled for local XAMPP compatibility
            // and a short timeout to prevent blocking the request.
            $url = "https://router.project-osrm.org/route/v1/driving/{$lon1},{$lat1};{$lon2},{$lat2}?overview=false";
            
            $response = Http::withoutVerifying()->timeout(3)->get($url);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['code']) && $data['code'] === 'Ok') {
                    $meters = $data['routes'][0]['distance'];
                    return round($meters / 1000, 2); // convert to km
                }
            }
        } catch (\Exception $e) {
            // Log error if needed: \Log::warning("OSRM API failed: " . $e->getMessage());
        }

        // fallback to haversine (straight line) if API fails or SSL issue occurs
        return $this->haversine($lat1, $lon1, $lat2, $lon2);
    }

    // public function buyNow(Request $request)
    // {
    //     try {
    //         $customer = $request->user();
    //         if (!$customer) {
    //             return response()->json([
    //                 'status' => false,
    //                 'message' => 'User not authenticated.'
    //             ], 401);
    //         }

    //         // 1. Validation
    //         $request->validate([
    //             'address_id'      => 'required|exists:addresses,id',
    //             'grocery_id'      => 'nullable|exists:groceries,id',
    //             'food_item_id'    => 'nullable|exists:food_items,id',
    //             'food_addon_id'   => 'nullable|exists:food_addons,id',
    //             'variant_id'      => 'nullable', // Optional for addons
    //             'quantity'        => 'required|integer|min:1',
    //             'payment_method'  => 'required|in:cod,razorpay'
    //         ]);

    //         // 2. Check Address Ownership
    //         $address = Address::where('id', $request->address_id)
    //             ->where('customer_id', $customer->id)
    //             ->first();

    //         if (!$address) {
    //             return response()->json([
    //                 'status' => false,
    //                 'message' => 'Invalid address.'
    //             ], 422);
    //         }

    //         DB::beginTransaction();

    //         // 3. Identify Product and calculate financial snapshots
    //         $product = null;
    //         $vendor = null;
    //         $price = 0;
    //         $profitAmount = 0;
    //         $distance = 0;
    //         $deliveryCharge = 0;

    //         if ($request->grocery_id) {
    //             $variant = GroceryVariant::with(['grocery.vendor'])->findOrFail($request->variant_id);
    //             $product = $variant->grocery;
    //             $vendor = $product->vendor;
    //             $price = (float)$variant->selling_price;
    //             $profitAmount = (float)($product->admin_profit_percent ?? 0) * $request->quantity;
    //         } elseif ($request->food_item_id) {
    //             $variant = FoodVariant::with(['food.vendor'])->findOrFail($request->variant_id);
    //             $product = $variant->food;
    //             $vendor = $product->vendor;
    //             $price = (float)$variant->price;
    //             $profitAmount = (float)($product->admin_profit_percent ?? 0) * $request->quantity;
    //         } elseif ($request->food_addon_id) {
    //             $product = FoodAddon::with('vendor')->findOrFail($request->food_addon_id);
    //             $vendor = $product->vendor;
    //             $price = (float)$product->price;
    //             $profitAmount = 0; 
    //         }

    //         if (!$vendor) {
    //             throw new Exception("Vendor information missing for this product.");
    //         }

    //         // 4. Distance & Delivery Charge Calculation
    //         if ($address->latitude && $address->longitude && $vendor->latitude && $vendor->longitude) {
    //             $distance = $this->calculateDistance(
    //                 $address->latitude,
    //                 $address->longitude,
    //                 $vendor->latitude,
    //                 $vendor->longitude
    //             );

    //             $slab = DeliveryFeeSlab::where('status', 1)
    //                 ->where('category', 'product')
    //                 ->where('min_distance_km', '<=', $distance)
    //                 ->where('max_distance_km', '>', $distance)
    //                 ->first();

    //             $slabFee = $slab ? (float) $slab->fee_amount : 0;
    //             $deliveryCharge = $slabFee + (float) ($product->delivery_charge ?? 0);
    //         } else {
    //             $deliveryCharge = (float) ($product->delivery_charge ?? 0);
    //         }

    //         // Don't count delivery charges for addons
    //         if ($request->food_addon_id) {
    //             $deliveryCharge = 0;
    //         }

    //         $subTotal = $price * $request->quantity;
    //         $discountAmount = 0;
    //         $totalAmount = ($subTotal + $deliveryCharge) - $discountAmount;

    //         // 5. Check for Applicable Product Offers (Grocery Only)
    //         $offers = [];
    //         if ($request->grocery_id) {
    //             $groceryItem = Grocery::find($request->grocery_id);
    //             if ($groceryItem) {
    //                 $catOffer = ProductOffer::where('status', 1)
    //                     ->where('grocery_cat_id', $groceryItem->category_id)
    //                     ->where('min_amount', '<=', $subTotal)
    //                     ->orderByDesc('min_amount')
    //                     ->first();
    //                 if ($catOffer) $offers[] = $catOffer;

    //                 // Also check general offer
    //                 $generalOffer = ProductOffer::where('status', 1)
    //                     ->whereNull('grocery_cat_id')
    //                     ->where('min_amount', '<=', $subTotal)
    //                     ->orderByDesc('min_amount')
    //                     ->first();
    //                 if ($generalOffer) $offers[] = $generalOffer;
    //             }
    //         }

    //         // 6. Create Main Order
    //         $orderNo = 'ORD' . date('YmdHis') . rand(10, 99);
    //         $orderStatus = ($request->payment_method == 'cod') ? 'placed' : 'pending_payment';

    //         $order = Order::create([
    //             'order_no' => $orderNo,
    //             'customer_id' => $customer->id,
    //             'address_id' => $request->address_id,
    //             'sub_total' => $subTotal,
    //             'delivery_charge' => $deliveryCharge,
    //             'discount_amount' => $discountAmount,
    //             'total_amount' => $totalAmount,
    //             'payment_method' => $request->payment_method,
    //             'order_status' => $orderStatus,
    //             'type' => $request->grocery_id ? 'ecommerce' : 'food'
    //         ]);

    //         // 7. Insert Primary Order Item
    //         $finalOrderType = $request->grocery_id ? 'ecommerce' : 'food';
    //         OrderItem::create([
    //             'order_id'      => $order->id,
    //             'grocery_id'    => $request->grocery_id ?: null,
    //             'food_item_id'  => $request->food_item_id ?: null,
    //             'food_addon_id' => $request->food_addon_id ?: null,
    //             'variant_id'    => (!$request->food_addon_id) ? $request->variant_id : null,
    //             'vendor_id'     => $vendor->id,
    //             'quantity'      => $request->quantity,
    //             'price'         => $price,
    //             'total_price'   => $subTotal,
    //             'profit_amount' => $profitAmount,
    //             'is_free_item'  => 0,
    //             'distance_km'   => $distance,
    //             'type'          => $finalOrderType
    //         ]);

    //         // Manage Stock for Ecommerce (Main Item)
    //         if ($request->grocery_id && $request->variant_id) {
    //             $variant = GroceryVariant::find($request->variant_id);
    //             if ($variant && $variant->stock !== null) {
    //                 $variant->stock = max(0, $variant->stock - $request->quantity);
    //                 if ($variant->stock <= 0) {
    //                     $variant->available = 'Out of Stock';
    //                 }
    //                 $variant->save();
    //             }
    //         }



    //         // 7. Handle Free Items from Offer
    //         foreach ($offers as $offer) {
    //             $freeVariant = GroceryVariant::with('grocery')->find($offer->free_variant_id);
    //             if ($freeVariant) {
    //                 $freeProductPrice = (float)($freeVariant->price ?? 0);
    //                 $adminProfit = (float)($freeVariant->grocery->admin_profit_percent ?? 0);
    //                 $vendorPayout = ($freeProductPrice - $adminProfit) * $offer->free_quantity;

    //                 OrderItem::create([
    //                     'order_id'      => $order->id,
    //                     'grocery_id'    => $offer->free_grocery_id,
    //                     'variant_id'    => $offer->free_variant_id,
    //                     'vendor_id'     => $freeVariant->grocery->vendor_id,
    //                     'quantity'      => $offer->free_quantity,
    //                     'price'         => 0,
    //                     'total_price'   => 0,
    //                     'profit_amount' => -$vendorPayout,
    //                     'is_free_item'  => 1,
    //                     'type'          => 'ecommerce'
    //                 ]);

    //                 // Manage Stock for Free Item
    //                 if ($freeVariant->stock !== null) {
    //                     $freeVariant->stock = max(0, $freeVariant->stock - $offer->free_quantity);
    //                     if ($freeVariant->stock <= 0) {
    //                         $freeVariant->available = 'Out of Stock';
    //                     }
    //                     $freeVariant->save();
    //                 }
    //             }
    //         }
    //         // 8. Handle Payment Integration
    //         $razorpayOrderId = null;
    //         if ($request->payment_method == 'razorpay') {
    //             $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
    //             $razorOrder = $api->order->create([
    //                 'receipt' => (string) $order->id,
    //                 'amount' => $totalAmount * 100, // Amount in paise
    //                 'currency' => 'INR'
    //             ]);
    //             $razorpayOrderId = $razorOrder['id'];
    //         }

    //         // 9. Record Payment Information
    //         Payment::create([
    //             'order_id' => $order->id,
    //             'payment_method' => $request->payment_method,
    //             'payment_status' => 'pending',
    //             'amount' => $totalAmount,
    //             'payment_gateway' => ($request->payment_method == 'razorpay') ? 'razorpay' : null,
    //             'razorpay_order_id' => $razorpayOrderId
    //         ]);

    //         DB::commit();

    //         // Notify Vendors for COD orders
    //         if ($request->payment_method == 'cod') {
    //             $this->notifyVendors($order->id);
    //             $this->logPurchaseActivity($order->id);
    //         }

    //         return response()->json([
    //             'status' => true,
    //             'message' => 'Buy now order created successfully',
    //             'order_id' => $order->id,
    //             'order_no' => $order->order_no,
    //             'razorpay_order_id' => $razorpayOrderId,
    //             'sub_total' => $subTotal,
    //             'delivery_charge' => $deliveryCharge,
    //             'total_amount' => $totalAmount
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();

    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Something went wrong: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function orderList(Request $request)
    {
        try {
            $customer = $request->user();

            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }

            $ordersQuery = Order::with(['items.grocery', 'items.variant.images', 'items.foodItem', 'items.foodVariant.images', 'items.foodAddon.images', 'items.vendor'])
                ->where('customer_id', $customer->id);

            if ($request->has('type')) {
                $ordersQuery->where('type', $request->type);
            }

            $orders = $ordersQuery->latest()->get();

            $data = [];
            foreach ($orders as $order) {
                $groupedItems = $order->items->groupBy('vendor_id');

                foreach ($groupedItems as $vendorId => $items) {
                    $vendor = $items->first()->vendor;
                    $data[] = [
                        'order_id' => $order->id,
                        'order_no' => $order->order_no,
                        'total_amount' => $order->total_amount, // Original grand total
                        'sub_total' => $order->sub_total,
                        'delivery_charge' => $order->delivery_charge,
                        'vendor_total' => $items->sum('total_price'),
                        'vendor_name' => $vendor->shop ?? ($vendor->name ?? 'N/A'),
                        'order_status' => $order->order_status,
                        'payment_method' => $order->payment_method,
                        'items_count' => $items->count(),
                        'items' => $items->map(function ($item) {
                            return [
                                'order_item_id' => $item->id,
                                'product_id'   => $item->grocery_id ?? $item->food_item_id ?? $item->food_addon_id,
                                'type'         => $item->grocery_id ? 'ecommerce' : ($item->food_item_id ? 'food' : 'addon'),
                                'name'         => $item->grocery->product_name ?? $item->foodItem->name ?? $item->foodAddon->name ?? 'N/A',
                                'price'        => $item->price,
                                'quantity'     => $item->quantity,
                                'image'        => $item->grocery_id 
                                    ? ($item->variant?->images->first() ? asset('storage/' . $item->variant->images->first()->image) : null)
                                    : ($item->food_item_id 
                                        ? ($item->foodVariant?->images->first() ? asset('storage/' . $item->foodVariant->images->first()->image) : null)
                                        : ($item->foodAddon?->images->first() ? asset('storage/' . $item->foodAddon->images->first()->image) : null)),
                                'is_free_item' => $item->is_free_item
                            ];
                        }),
                    ];
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'Order list fetched successfully',
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong. Please try again later.'
            ], 500);
        }
    }

    public function orderDetails($id, Request $request)
    {
        try {
            $customer = $request->user();

            $order = Order::with(['items.grocery', 'items.variant.images', 'items.foodItem', 'items.foodVariant.images', 'items.foodAddon.images', 'items.delivery', 'address'])
                ->where('customer_id', $customer->id)
                ->find($id);

            if (!$order) {
                return response()->json([
                    'status' => false,
                    'message' => 'Order not found'
                ], 404);
            }

            $data = [
                'order_id' => $order->id,
                'order_no' => $order->order_no,
                'sub_total' => $order->sub_total,
                'delivery_charge' => $order->delivery_charge,
                'discount_amount' => $order->discount_amount,
                'total_amount' => $order->total_amount,
                'order_status' => $order->order_status,
                'payment_method' => $order->payment_method,
                'address' => [
                    'full_name' => $order->address->full_name ?? null,
                    'phone' => $order->address->phone ?? null,
                    'street_address' => $order->address->street_address ?? null,
                    'city' => $order->address->city ?? null,
                    'state' => $order->address->state ?? null,
                    'zip_code' => $order->address->zip_code ?? null,
                ],
                'items' => $order->items->map(function ($item) {
                    return [
                        'order_item_id' => $item->id,
                        'product_id'   => $item->grocery_id ?? $item->food_item_id ?? $item->food_addon_id,
                        'type'         => $item->grocery_id ? 'ecommerce' : ($item->food_item_id ? 'food' : 'addon'),
                        'name'         => $item->grocery->product_name ?? $item->foodItem->name ?? $item->foodAddon->name ?? 'N/A',
                        'price'        => $item->price,
                        'quantity'     => $item->quantity,
                        'total_price'  => $item->total_price,
                        'image'        => $item->grocery_id 
                            ? ($item->variant?->images->first() ? asset('storage/' . $item->variant->images->first()->image) : null)
                            : ($item->food_item_id 
                                ? ($item->foodVariant?->images->first() ? asset('storage/' . $item->foodVariant->images->first()->image) : null)
                                : ($item->foodAddon?->images->first() ? asset('storage/' . $item->foodAddon->images->first()->image) : null)),
                        'is_free_item'    => $item->is_free_item,
                        'delivery_status' => $item->delivery->status ?? 'pending'
                    ];
                })
            ];

            return response()->json([
                'status' => true,
                'message' => 'Order details fetched',
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel Order API
     */
    public function cancelOrder(Request $request, $id)
    {
        try {
            $customer = $request->user();
            $order = Order::where('id', $id)->where('customer_id', $customer->id)->first();
            if (!$order) {
                return response()->json([
                    'status' => false,
                    'message' => 'Order not found.'
                ], 404);
            }
            // $allowedStatuses = ['pending_payment'];
            // if (!in_array($order->order_status, $allowedStatuses)) {
            //     return response()->json([
            //         'status'  => false,
            //         'message' => 'This order cannot be cancelled because it is already ' . $order->order_status . '.'
            //     ], 400);
            // }
            DB::beginTransaction();
            // 3. Update Order Status
            $order->update([
                'order_status' => 'cancelled'
            ]);
            Payment::where('order_id', $order->id)->update([
                'payment_status' => 'cancelled'
            ]);

            // Notify Admin of Cancellation
            \App\Services\FirebaseService::notifyAdmin(
                'order_cancelled',
                'Order Cancelled',
                "Order #{$order->order_no} has been cancelled by the customer.",
                ['order_id' => $order->id, 'order_no' => $order->order_no]
            );

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Order has been cancelled successfully.'
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Failed to cancel order: ' . $e->getMessage()
            ], 500);
        }
    }

    public function cancelledOrderList(Request $request)
    {
        try {

            $customer = $request->user();

            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }

            // Get only cancelled orders
            $ordersQuery = Order::with(['items.grocery', 'items.variant.images', 'items.foodItem', 'items.foodVariant.images', 'items.foodAddon.images', 'items.vendor'])
                ->where('customer_id', $customer->id)
                ->where('order_status', 'cancelled');

            if ($request->has('type')) {
                $ordersQuery->where('type', $request->type);
            }

            $orders = $ordersQuery->latest()->get();

            $data = [];
            foreach ($orders as $order) {
                $groupedItems = $order->items->groupBy('vendor_id');

                foreach ($groupedItems as $vendorId => $items) {
                    $vendor = $items->first()->vendor;

                    $data[] = [
                        'order_id' => $order->id,
                        'order_no' => $order->order_no,
                        'total_amount' => $order->total_amount,
                        'sub_total' => $order->sub_total,
                        'delivery_charge' => $order->delivery_charge,
                        'vendor_total' => $items->sum('total_price'),
                        'vendor_name' => $vendor->shop ?? ($vendor->name ?? 'N/A'),
                        'order_status' => $order->order_status,
                        'payment_method' => $order->payment_method,
                        'items_count' => $items->count(),
                        'items' => $items->map(function ($item) {
                            return [
                                'order_item_id' => $item->id,
                                'product_id'   => $item->grocery_id ?? $item->food_item_id ?? $item->food_addon_id,
                                'type'         => $item->grocery_id ? 'ecommerce' : ($item->food_item_id ? 'food' : 'addon'),
                                'name'         => $item->grocery->product_name ?? $item->foodItem->name ?? $item->foodAddon->name ?? 'N/A',
                                'price'        => $item->price,
                                'quantity'     => $item->quantity,
                                'image'        => $item->grocery_id 
                                    ? ($item->variant?->images->first() ? asset('storage/' . $item->variant->images->first()->image) : null)
                                    : ($item->food_item_id 
                                        ? ($item->foodVariant?->images->first() ? asset('storage/' . $item->foodVariant->images->first()->image) : null)
                                        : ($item->foodAddon?->images->first() ? asset('storage/' . $item->foodAddon->images->first()->image) : null)),
                                'is_free_item' => $item->is_free_item
                            ];
                        }),
                    ];
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'Cancelled order list fetched successfully',
                'data' => $data
            ]);
        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.'
            ], 500);
        }
    }

    /**
     * Private helper to notify each vendor about their portion of the order
     */
    private function notifyVendors($orderId)
    {
        $order = Order::with(['items.grocery', 'items.foodItem', 'items.foodAddon', 'customer'])->find($orderId);
        if (!$order)
            return;

        // Group items by vendor_id
        $vendorItems = $order->items->groupBy('vendor_id');

        foreach ($vendorItems as $vendorId => $items) {
            $vendor = Vendor::find($vendorId);
            if ($vendor) {
                $itemDetails = $items->map(function ($item) {
                    return [
                        'name'     => $item->grocery->product_name ?? $item->foodItem->name ?? $item->foodAddon->name ?? 'Product',
                        'quantity' => $item->quantity,
                        'price'    => $item->price
                    ];
                })->toArray();

                $vendor->notify(new NewOrderNotification(
                    $order->id,
                    $order->order_no,
                    $order->customer->name ?? 'User',
                    $itemDetails
                ));

                // Real-time notification for Vendor
                \App\Services\FirebaseService::notifyVendor(
                    $vendorId, 
                    'new_order', 
                    'New Order Received!', 
                    "You have a new order #{$order->order_no}",
                    ['order_id' => $order->id, 'order_no' => $order->order_no]
                );

                // Real-time notification for Admin
                \App\Services\FirebaseService::notifyAdmin(
                    'new_order', 
                    'New Platform Order', 
                    "A new order #{$order->order_no} has been placed.",
                    ['order_id' => $order->id, 'order_no' => $order->order_no]
                );
            }
        }
    }

    /**
     * Helper: Calculate the highest delivery charge from cart items (per vendor)
     */
    private function getDeliveryChargeForCart($address, $cartItems)
    {
        if (!$address || !$address->latitude || !$address->longitude || $cartItems->isEmpty()) {
            return 0;
        }

        $individualCharges = [];
        $vendorDistances = [];

        foreach ($cartItems as $item) {
            $product = $item->grocery ?? $item->foodItem ?? $item->foodAddon;

            // Don't count delivery charges for addons
            if ($item->food_addon_id) {
                continue;
            }

            $vendor = $product->vendor ?? null;

            if (!$vendor || !$vendor->latitude || !$vendor->longitude) {
                $individualCharges[] = (float)($product->delivery_charge ?? 0);
                continue;
            }

            $vendorId = $vendor->id;
            if (!isset($vendorDistances[$vendorId])) {
                $vendorDistances[$vendorId] = $this->calculateDistance(
                    $address->latitude,
                    $address->longitude,
                    $vendor->latitude,
                    $vendor->longitude
                );
            }
            $distance = $vendorDistances[$vendorId];

            $slab = DeliveryFeeSlab::where('status', 1)
                ->where('category', 'product')
                ->where('min_distance_km', '<=', $distance)
                ->where('max_distance_km', '>', $distance)
                ->first();

            $slabFee = $slab ? (float)$slab->fee_amount : 0;
            $baseCharge = (float)($product->delivery_charge ?? 0);
            
            $individualCharges[] = $slabFee + $baseCharge;
        }

        return !empty($individualCharges) ? max($individualCharges) : 0;
    }
    private function logPurchaseActivity($orderId)
    {
        try {
            $order = Order::with('items.grocery')->find($orderId);
            if (!$order) return;

            foreach ($order->items as $item) {
                if (!$item->grocery_id) continue;

                CustomerActivity::create([
                    'customer_id'    => $order->customer_id,
                    'grocery_id'     => $item->grocery_id,
                    'category_id'    => $item->grocery->category_id,
                    'subcategory_id' => $item->grocery->subcategory_id,
                    'activity_type'  => 'purchase',
                    'score'          => 10,
                ]);
            }
        } catch (\Exception $e) {
            \Log::error("Failed to log purchase activity: " . $e->getMessage());
        }
    }
}
