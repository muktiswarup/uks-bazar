<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Helpers\Helper;
use Illuminate\Support\Facades\Storage;
use Exception;
use Illuminate\Validation\Rules\Password;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vendor = auth('vendor')->user();
        $vendorId = $vendor->id;

        // 1. Core Analytics Stats
        $stats = [
            'wallet_balance' => $vendor->wallet_balance ?? 0.00,
            'total_revenue' => \App\Models\OrderItem::where('vendor_id', $vendorId)
                ->whereHas('order', fn($q) => $q->where('order_status', 'delivered'))
                ->sum('total_price'),
            'total_orders' => \App\Models\OrderItem::where('vendor_id', $vendorId)
                ->distinct('order_id')
                ->count(),
            'total_products' => ($vendor->category == 'Restaurant') 
                ? \App\Models\FoodItem::where('vendor_id', $vendorId)->count()
                : \App\Models\Grocery::where('vendor_id', $vendorId)->count(),
        ];

        // 2. Top 10 Best Selling Products
        $topSellingProducts = \App\Models\OrderItem::where('vendor_id', $vendorId)
            ->select('food_item_id', 'grocery_id', \DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('food_item_id', 'grocery_id')
            ->orderByDesc('total_sold')
            ->limit(10)
            ->with(['foodItem', 'grocery'])
            ->get();

        // 3. Top Rated Products
        $topRatedProducts = \App\Models\ProductRating::where(function($query) use ($vendorId) {
                $query->whereHas('foodItem', fn($q) => $q->where('vendor_id', $vendorId))
                      ->orWhereHas('grocery', fn($q) => $q->where('vendor_id', $vendorId));
            })
            ->select('food_item_id', 'grocery_id', \DB::raw('AVG(rating) as avg_rating'), \DB::raw('COUNT(*) as total_reviews'))
            ->groupBy('food_item_id', 'grocery_id')
            ->orderByDesc('avg_rating')
            ->limit(5)
            ->with(['foodItem', 'grocery'])
            ->get();

        // 4. Recent Transactions (Orders)
        $recentOrders = \App\Models\Order::whereHas('items', fn($q) => $q->where('vendor_id', $vendorId))
            ->with(['customer', 'items' => fn($q) => $q->where('vendor_id', $vendorId)])
            ->latest()
            ->limit(5)
            ->get();

        // 5. Vendor Specific Notifications
        $notifications = collect();

        // New Orders
        $newOrders = \App\Models\Order::whereHas('items', fn($q) => $q->where('vendor_id', $vendorId))
            ->where('created_at', '>=', now()->subDays(2))
            ->latest()
            ->limit(5)
            ->get();
        foreach($newOrders as $order) {
            $notifications->push([
                'title' => 'New Order Received',
                'message' => "Order #{$order->order_no} has been placed for your products.",
                'time' => $order->created_at->diffForHumans(),
                'type' => 'order',
                'icon' => 'fa-shopping-cart',
                'color' => 'primary'
            ]);
        }

        // Payout Updates
        $payouts = \App\Models\VendorWalletTransaction::where('vendor_id', $vendorId)
            ->where('category', 'withdrawal')
            ->where('updated_at', '>=', now()->subDays(3))
            ->latest()
            ->limit(3)
            ->get();
        foreach($payouts as $payout) {
            $statusText = $payout->status == 'paid' ? 'Approved & Paid' : ($payout->status == 'rejected' ? 'Rejected' : 'is Pending');
            $notifications->push([
                'title' => 'Payout Update',
                'message' => "Your withdrawal request for ₹".number_format($payout->amount)." {$statusText}.",
                'time' => $payout->updated_at->diffForHumans(),
                'type' => 'wallet',
                'icon' => 'fa-wallet',
                'color' => $payout->status == 'paid' ? 'success' : ($payout->status == 'rejected' ? 'danger' : 'warning')
            ]);
        }

        $notifications = $notifications->sortByDesc('time')->values();

        return view('vendor.dashboard', compact('stats', 'topSellingProducts', 'topRatedProducts', 'recentOrders', 'vendor', 'notifications'));
    }

    /**
     * Show the profile page.
     */
    public function profile()
    {
        $vendor = auth('vendor')->user();
        return view('vendor.profile', compact('vendor'));
    }

    public function updateProfile(Request $request)
    {
        // Get the authenticated vendor
        $vendor = auth('vendor')->user();
        // 1. Validation
        $request->validate([
            'name'          => 'required|string|max:255',
            'mail'          => 'required|email|unique:vendors,mail,' . $vendor->id,
            'contact'       => 'nullable|string|max:20',
            'shop'          => 'nullable|string|max:255',
            'address'       => 'nullable|string',
            'gst'           => 'nullable|string|max:50',
            'bank'          => 'nullable|string|max:255',
            'ifsc'          => 'nullable|string|max:20',
            'gender'        => 'nullable|in:Male,Female',
            'state'         => 'nullable|string|max:100',
            'district'      => 'nullable|string|max:100',
            'pincode'       => 'nullable|string|max:10',
            'aadhar_image'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'pan_image'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'license_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'gst_doc'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            // 2. Prepare Data for Update (Text Fields)
            $data = $request->only([
                'name',
                'mail',
                'contact',
                'shop',
                'address',
                'gst',
                'bank',
                'ifsc',
                'gender',
                'state',
                'district',
                'pincode'
            ]);
            $documentFields = ['aadhar_image', 'pan_image', 'license_image', 'gst_doc'];
            foreach ($documentFields as $field) {
                if ($request->hasFile($field)) {
                    if ($vendor->$field && Storage::exists('public/' . $vendor->$field)) {
                        Storage::delete('public/' . $vendor->$field);
                    }
                    $data[$field] = Helper::uploadImage($request->file($field), 'vendors/documents');
                }
            }
            // 4. Update Vendor Record
            $vendor->update($data);
            return redirect()->back()->with('success', 'Profile updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function changePassword()
    {
        return view('vendor.change-password');
    }

    public function updatePassword(Request $request)
    {
        // 1. Validation
        $request->validate([
            'current_password' => ['required'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->letters()->numbers()
            ],
        ]);

        $vendor = auth('vendor')->user();

        // 2. Check if current password matches
        if (!Hash::check($request->current_password, $vendor->password)) {
            return redirect()->back()->with('error', 'The current password does not match our records.');
        }

        // 3. Update the password
        try {
            $vendor->update([
                'password' => Hash::make($request->password)
            ]);

            return redirect()->back()->with('success', 'Password updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
