<?php

namespace App\Http\Controllers\UserApi;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Grocery;
use App\Models\GroceryCat;
use App\Models\GroceryVariant;
use App\Models\ProductOffer;
use App\Models\ProductRating;
use App\Services\SMSService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\CustomerActivity;
use Illuminate\Support\Facades\DB;
use App\Models\FoodMenu;
use App\Models\FoodItem;
use App\Models\FoodVariant;
use App\Models\ContactMessage;
use App\Models\Pincode;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Send OTP - Works for both Login and Registration
     */
    public function sendOtp(Request $request)
    {
        try {
            $request->validate([
                'phoneno' => 'required|digits:10'
            ]);
            $phone = $request->phoneno;
            // Check existing user
            $existingUser = Customer::where('phone', $phone)->first();
            if ($existingUser) {
                return response()->json([
                    'status' => false,
                    'message' => 'User already registered with this mobile number'
                ], 400);
            }
            // Generate OTP
            $otp = rand(1000, 9999);

            Cache::put(
                'otp_' . $phone,
                $otp,
                now()->addMinutes(10)
            );
            $num = $phone;

            $smsService = new SMSService();
            $data = $smsService->sendOtp($num, $otp);

            // Debug response

            // Debug response
            if (!$data) {
                return response()->json([
                    'status' => false,
                    'message' => 'SMS sending failed'
                ]);
            }

            return response()->json([
                'status' => true,
                'message' => 'OTP sent successfully',
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Verify OTP & Return Auth Token
     */
    public function verifyOtp(Request $request)
    {
        try {

            $request->validate([
                'phoneno' => 'required|digits:10',
                'otp' => 'required|digits:4'
            ]);

            $phone = $request->phoneno;

            // Get OTP from cache
            $cachedOtp = Cache::get('otp_' . $phone);

            if (!$cachedOtp || $cachedOtp != $request->otp) {

                return response()->json([
                    'status' => false,
                    'message' => 'Invalid or expired OTP'
                ], 401);
            }

            // Remove OTP after verification
            Cache::forget('otp_' . $phone);

            // Create customer after OTP verified
            $customer = Customer::create([
                'phone' => $phone
            ]);

            // Generate token
            $token = $customer->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status' => true,
                'message' => 'OTP verified successfully',
                'token' => $token,
                'customer_id' => $customer->id
            ]);
        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function register(Request $request)
    {
        try {
            // ✅ Validation Rules + Messages
            $request->validate([
                'phone' => 'required|digits:10|exists:customer,phone',
                'name' => 'required|string|max:100',
                'email' => 'required|email|max:255|unique:customer,email',
                'state' => 'required|string|max:100',
                'city' => 'required|string|max:100',
                'pin' => 'required|digits:6'
            ], [

                'phone.required' => 'Mobile number is required.',
                'phone.digits' => 'Mobile number must be 10 digits.',
                'phone.exists' => 'Please verify OTP before registration.',

                'name.required' => 'Full name is required.',
                'name.max' => 'Full name cannot exceed 100 characters.',

                'email.required' => 'Email address is required.',
                'email.email' => 'Enter a valid email address.',
                'email.unique' => 'This email is already registered.',

                'state.required' => 'State is required.',

                'city.required' => 'District is required.',

                'pin.required' => 'Pincode is required.',
                'pin.digits' => 'Pincode must be 6 digits.'

            ]);

            // ✅ Find Customer
            $customer = Customer::where('phone', $request->phone)->first();

            if (!$customer) {

                return response()->json([
                    'status' => false,
                    'message' => 'Customer not found.'
                ], 404);
            }

            // ✅ Check Profile Already Completed
            if (!is_null($customer->name)) {

                return response()->json([
                    'status' => false,
                    'message' => 'Profile already completed.'
                ], 400);
            }

            // ✅ Update Customer Details
            $customer->update([
                'name' => $request->name,
                'email' => $request->email,
                'state' => $request->state,
                'city' => $request->city,
                'pin' => $request->pin
            ]);

            // ✅ Generate Token
            $token = $customer->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status' => true,
                'message' => 'Registration completed successfully.',
                'token' => $token,
                'token_type' => 'Bearer',
                'data' => $customer
            ]);
        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function profile(Request $request)
    {
        try {
            // Get logged-in user from token
            $customer = $request->user();
            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }
            return response()->json([
                'status' => true,
                'message' => 'Profile fetched successfully.',
                'data' => $customer
            ]);
        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function updateProfile(Request $request)
    {
        try {
            // Get logged-in user
            $customer = $request->user();
            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }

            // Validation
            $request->validate([
                'name' => 'required|string|max:100',
                'email' => 'required|email|max:255|unique:customer,email,' . $customer->id,
                'state' => 'required|string|max:100',
                'city' => 'required|string|max:100',
                'pin' => 'required|digits:6',
                'address' => 'nullable|string|max:255'
            ], [
                'name.required' => 'Full name is required.',
                'email.required' => 'Email address is required.',
                'email.email' => 'Enter valid email address.',
                'email.unique' => 'Email already exists.',
                'state.required' => 'State is required.',
                'city.required' => 'District is required.',
                'pin.required' => 'Pincode is required.',
                'pin.digits' => 'Pincode must be 6 digits.'
            ]);

            // Update Profile
            $customer->update([
                'name' => $request->name,
                'email' => $request->email,
                'state' => $request->state,
                'city' => $request->city,
                'pin' => $request->pin,
                'address' => $request->address
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Profile updated successfully.',
                'data' => $customer
            ]);
        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function logout(Request $request)
    {
        try {
            $customer = $request->user();
            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }
            // Delete current access token
            $request->user()->currentAccessToken()->delete();
            return response()->json([
                'status' => true,
                'message' => 'Logged out successfully.'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function categoryList(Request $request)
    {
        try {
            $type = $request->query('type', 'ecommerce');

            if ($type === 'food') {
                $categories = FoodMenu::withCount([
                    'variants' => function ($query) {
                        $query->where('food_items.admin_profit_percent', '>', 0)
                              ->where('food_items.status', 1);
                    }
                ])
                    ->latest()
                    ->get()
                    ->map(function ($menu) {
                        return [
                            'name' => $menu->name,
                            'actualCategory' => base64_encode($menu->id),
                            'image' => $menu->image
                                ? asset('storage/' . $menu->image)
                                : null,
                            'itemCount' => $menu->variants_count . ' Items',
                        ];
                    });
            } else {
                // Load groceries count using relationship
                $categories = GroceryCat::withCount([
                    'variants' => function ($query) {
                        $query->where('groceries.admin_profit_percent', '>', 0);
                    }
                ])
                    ->latest()
                    ->get()
                    ->map(function ($cat) {
                        return [
                            'name' => $cat->category,
                            'actualCategory' => base64_encode($cat->id),
                            'image' => $cat->img
                                ? asset('storage/' . $cat->img)
                                : null,
                            'itemCount' => $cat->variants_count . ' Items',
                        ];
                    });
            }

            return response()->json([
                'status' => true,
                'message' => 'Category list fetched successfully',
                'data' => $categories
            ], 200);
        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /*************************** *****************************************************/
    public function loginSendOtp(Request $request)
    {
        try {
            $request->validate([
                'phoneno' => 'required|digits:10'
            ]);
            $phone = $request->phoneno;
            // Check existing user
            $customer = Customer::where('phone', $phone)->first();

            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not registered.'
                ], 404);
            }
            // Generate OTP
            // $otp = rand(1000, 9999);
            $otp = 1234;

            Cache::put(
                'otp_' . $phone,
                $otp,
                now()->addMinutes(10)
            );
            $num = $phone;

            // $smsService = new SMSService();
            // $data = $smsService->sendOtp($num, $otp);

            // Debug response

            // Debug response
            // if (!$data) {
            //     return response()->json([
            //         'status' => false,
            //         'message' => 'SMS sending failed'
            //     ]);
            // }

            return response()->json([
                'status' => true,
                'message' => 'OTP sent successfully',
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function loginVerifyOtp(Request $request)
    {
        try {
            $request->validate([
                'phoneno' => 'required|digits:10',
                'otp' => 'required|digits:4'
            ]);

            $phone = $request->phoneno;

            // ✅ FIXED CACHE KEY
            $cachedOtp = Cache::get('otp_' . $phone);

            if (!$cachedOtp || $cachedOtp != $request->otp) {

                return response()->json([
                    'status' => false,
                    'message' => 'Invalid or expired OTP'
                ], 401);
            }

            // Remove OTP
            Cache::forget('otp_' . $phone);

            // Get user
            $customer = Customer::where('phone', $phone)->first();

            if (!$customer) {

                return response()->json([
                    'status' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Generate token
            $token = $customer
                ->createToken('auth_token')
                ->plainTextToken;

            return response()->json([
                'status' => true,
                'message' => 'Login successful',
                'token' => $token,
                'token_type' => 'Bearer',
                'data' => $customer
            ]);
        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function categoryWiseProducts(Request $request, $category_id): JsonResponse
    {
        try {
            $type = $request->query('type', 'ecommerce');
            $categoryId = base64_decode($category_id);

            if ($type === 'food') {
                $category = FoodMenu::find($categoryId);
                if (!$category) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Food category not found'
                    ], 404);
                }

                $products = FoodItem::with([
                    'menu',
                    'variants.images',
                    'vendor'
                ])
                    ->where('food_menu_id', $categoryId)
                    ->where('status', 1)
                    ->where('admin_profit_percent', '>', 0)
                    ->paginate(9);

                $data = $products->getCollection()->flatMap(function ($product) {
                    return $product->variants->map(function ($variant) use ($product) {
                        $images = $variant->images->map(function ($img) {
                            return asset('storage/' . $img->image);
                        })->values();

                        return [
                            'id' => $product->id,
                            'variant_id' => $variant->id,
                            'name' => $product->name . ' (' . $variant->quantity . ' ' . $variant->unit . ')',
                            'brand' => $product->vendor->shop ?? 'UKS FOOD',
                            'price' => $variant->selling_price,
                            'originalPrice' => $variant->mrp,
                            'description' => $product->description,
                            'category' => $product->menu->name ?? null,
                            'image' => $images->first() ?: ($product->variants->first()?->images->first() ? asset('storage/' . $product->variants->first()->images->first()->image) : null),
                            'images' => $images,
                            'rating' => 4.5,
                            'rating_count' => 120,
                            'type' => 'food',
                            'available' => $variant->available,
                        ];
                    });
                })->values();

                $categoryName = $category->name;
            } else {
                // Default to ecommerce/grocery
                $category = GroceryCat::find($categoryId);

                if (!$category) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Category not found'
                    ], 404);
                }
                $products = Grocery::with([
                    'category',
                    'variants.images',
                    'variants.grocery'
                ])
                    ->where('category_id', $categoryId)
                    ->where('admin_profit_percent', '>', 0)
                    ->withAvg('ratings as avg_rating', 'rating')
                    ->withCount('ratings')
                    ->paginate(9);

                $data = $products->getCollection()->flatMap(function ($product) {
                    return $product->variants->map(function ($variant) use ($product) {
                        $images = $variant->images->map(function ($img) {
                            return asset(
                                'storage/' . $img->image
                            );
                        })->values();
                        return [
                            'id' => $product->id,
                            'variant_id' => $variant->id,
                            'name' => $product->product_name . ' (' . $variant->quantity . ' ' . $variant->unit . ')',
                            'brand' => 'UKS BAZAR',
                            'price' => $variant->selling_price,
                            'originalPrice' => $variant->mrp,
                            'description' => $product->description,
                            'category' => $product->category->category ?? null,
                            'image' => $images->first() ?: ($product->variants->first()?->images->first() ? asset('storage/' . $product->variants->first()->images->first()->image) : null),
                            'images' => $images,
                            'rating' => round($product->avg_rating ?? 0, 1),
                            'rating_count' => $product->ratings_count ?? 0,
                            'type' => 'ecommerce',
                            'stock' => $variant->stock ?? 0,
                        ];
                    });
                })->values();

                $categoryName = $category->category;
            }

            return response()->json([
                'status' => true,
                'message' => 'Category wise products fetched successfully',
                'category_name' => $categoryName,
                'data' => $data,
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'total' => $products->total(),
            ], 200);
        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function productList(Request $request): JsonResponse
    {
        try {
            $type = $request->query('type', 'ecommerce');
            $isRandom = $request->query('random') === 'true';
            $isNewArrival = $request->query('new_arrival') === 'true';

            if ($type === 'food') {
                $products = FoodItem::with([
                    'menu',
                    'variants.images',
                    'vendor'
                ])
                    ->where('status', 1)
                    ->where('admin_profit_percent', '>', 0)
                    ->when($isRandom, function ($q) {
                        return $q->inRandomOrder();
                    })
                    ->when($isNewArrival, function ($q) {
                        return $q->latest();
                    })
                    ->paginate(9);

                $data = $products->getCollection()->flatMap(function ($product) {
                    return $product->variants->map(function ($variant) use ($product) {
                        $images = $variant->images->map(function ($img) {
                            return asset('storage/' . $img->image);
                        })->values();

                        return [
                            'id' => $product->id,
                            'variant_id' => $variant->id,
                            'name' => $product->name . ' (' . $variant->quantity . ' ' . $variant->unit . ')',
                            'brand' => $product->vendor->shop ?? 'UKS FOOD',
                            'price' => $variant->selling_price,
                            'originalPrice' => $variant->mrp,
                            'description' => $product->description,
                            'category' => $product->menu->name ?? null,
                            'image' => $images->first() ?: ($product->variants->first()?->images->first() ? asset('storage/' . $product->variants->first()->images->first()->image) : null),
                            'images' => $images,
                            'rating' => 4.5, // Default for food for now
                            'rating_count' => 120, // Default for food for now
                            'type' => 'food',
                            'available' => $variant->available,
                        ];
                    });
                })->values();
            } else {
                $products = Grocery::with([
                    'category',
                    'variants.images',
                    'variants.grocery',
                    'vendor'
                ])
                    ->withAvg('ratings as avg_rating', 'rating')
                    ->where('admin_profit_percent', '>', 0)
                    ->when($isRandom, function ($q) {
                        return $q->inRandomOrder();
                    })
                    ->when($isNewArrival, function ($q) {
                        return $q->latest();
                    })
                    ->withCount('ratings')
                    ->paginate(9);

                $data = $products->getCollection()->flatMap(function ($product) {
                    return $product->variants->map(function ($variant) use ($product) {
                        $images = $variant->images->map(function ($img) {
                            return asset('storage/' . $img->image);
                        })->values();

                        return [
                            'id' => $product->id,
                            'variant_id' => $variant->id,
                            'name' => $product->product_name . ' (' . $variant->quantity . ' ' . $variant->unit . ')',
                            'brand' => $product->vendor->shop ?? 'UKS BAZAR',
                            'price' => $variant->selling_price,
                            'originalPrice' => $variant->mrp,
                            'description' => $product->description,
                            'category' => $product->category->category ?? null,
                            'image' => $images->first() ?: ($product->variants->first()?->images->first() ? asset('storage/' . $product->variants->first()->images->first()->image) : null),
                            'images' => $images,
                            'rating' => round($product->avg_rating ?? 0, 1),
                            'rating_count' => $product->ratings_count ?? 0,
                            'type' => 'ecommerce',
                            'stock' => $variant->stock ?? 0,
                        ];
                    });
                })->values();
            }

            return response()->json([
                'status' => true,
                'message' => 'Product list fetched successfully',
                'data' => $data,
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'total' => $products->total(),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function search(Request $request): JsonResponse
    {
        try {
            $query = $request->query('query');
            $type = $request->query('type', 'ecommerce');
            $categoryId = $request->query('category_id');

            // Handle base64 encoded categoryId if present
            if ($categoryId && !is_numeric($categoryId)) {
                $categoryId = base64_decode($categoryId);
            }

            if (!$query) {
                return response()->json([
                    'status' => false,
                    'message' => 'Search query is required',
                ], 400);
            }

            $categoryName = null;
            if ($categoryId) {
                if ($type === 'food') {
                    $categoryName = FoodMenu::find($categoryId)?->name;
                } else {
                    $categoryName = GroceryCat::find($categoryId)?->category;
                }
            }

            if ($type === 'food') {
                $products = FoodItem::with([
                    'menu',
                    'variants.images',
                    'vendor'
                ])
                    ->where('status', 1)
                    ->where('admin_profit_percent', '>', 0)
                    ->when($categoryId, function ($q) use ($categoryId) {
                        return $q->where('food_menu_id', $categoryId);
                    })
                    ->where(function ($q) use ($query) {
                        $q->where('name', 'LIKE', "%{$query}%")
                            ->orWhere('description', 'LIKE', "%{$query}%");
                    })
                    ->paginate(9);

                $data = $products->getCollection()->flatMap(function ($product) {
                    return $product->variants->map(function ($variant) use ($product) {
                        $images = $variant->images->map(function ($img) {
                            return asset('storage/' . $img->image);
                        })->values();

                        return [
                            'id' => $product->id,
                            'variant_id' => $variant->id,
                            'name' => $product->name . ' (' . $variant->quantity . ' ' . $variant->unit . ')',
                            'brand' => $product->vendor->shop ?? 'UKS FOOD',
                            'price' => $variant->selling_price,
                            'originalPrice' => $variant->mrp,
                            'description' => $product->description,
                            'category' => $product->menu->name ?? null,
                            'image' => $images->first() ?: ($product->variants->first()?->images->first() ? asset('storage/' . $product->variants->first()->images->first()->image) : null),
                            'images' => $images,
                            'rating' => 4.5,
                            'rating_count' => 120,
                            'type' => 'food',
                            'available' => $variant->available,
                        ];
                    });
                })->values();
            } else {
                $products = Grocery::with([
                    'category',
                    'variants.images',
                    'variants.grocery',
                    'vendor'
                ])
                    ->withAvg('ratings as avg_rating', 'rating')
                    ->where('admin_profit_percent', '>', 0)
                    ->when($categoryId, function ($q) use ($categoryId) {
                        return $q->where('category_id', $categoryId);
                    })
                    ->where(function ($q) use ($query) {
                        $q->where('product_name', 'LIKE', "%{$query}%")
                            ->orWhere('description', 'LIKE', "%{$query}%");
                    })
                    ->withCount('ratings')
                    ->paginate(9);

                $data = $products->getCollection()->flatMap(function ($product) {
                    return $product->variants->map(function ($variant) use ($product) {
                        $images = $variant->images->map(function ($img) {
                            return asset('storage/' . $img->image);
                        })->values();

                        return [
                            'id' => $product->id,
                            'variant_id' => $variant->id,
                            'name' => $product->product_name . ' (' . $variant->quantity . ' ' . $variant->unit . ')',
                            'brand' => $product->vendor->shop ?? 'UKS BAZAR',
                            'price' => $variant->selling_price,
                            'originalPrice' => $variant->mrp,
                            'description' => $product->description,
                            'category' => $product->category->category ?? null,
                            'image' => $images->first() ?: ($product->variants->first()?->images->first() ? asset('storage/' . $product->variants->first()->images->first()->image) : null),
                            'images' => $images,
                            'rating' => round($product->avg_rating ?? 0, 1),
                            'rating_count' => $product->ratings_count ?? 0,
                            'type' => 'ecommerce',
                            'stock' => $variant->stock ?? 0,
                        ];
                    });
                })->values();
            }

            return response()->json([
                'status' => true,
                'message' => 'Search results fetched successfully',
                'category_name' => $categoryName,
                'data' => $data,
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'total' => $products->total(),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }


    public function contactUs(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'subject' => 'required|string|max:255',
                'message' => 'required|string',
            ]);

            $contactMessage = ContactMessage::create($request->all());

            // Notify Admin via Real-time Service
            \App\Services\FirebaseService::notifyAdmin(
                'new_contact_message',
                'New Inquiry Received',
                "New message from '{$contactMessage->name}' regarding '{$contactMessage->subject}'.",
                ['contact_id' => $contactMessage->id]
            );

            // Send Email to Admin
            try {
                \Illuminate\Support\Facades\Mail::to('swainuttamkumar99@gmail.com')->send(new \App\Mail\NewContactMessageMail($contactMessage));
            } catch (\Exception $e) {
                // Log error but don't stop the process
                \Illuminate\Support\Facades\Log::error('Admin contact mail failed: ' . $e->getMessage());
            }

            return response()->json([
                'status' => true,
                'message' => 'Message sent successfully. We will get back to you soon.',
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function productDetails(Request $request): JsonResponse
    {
        try {
            $customer = Auth::guard('sanctum')->user();
            $id = $request->id;
            $type = $request->query('type', 'ecommerce');

            if ($type === 'food') {
                $product = FoodItem::with([
                    'menu',
                    'variants.images',
                    'vendor'
                ])->where('admin_profit_percent', '>', 0)->find($id);

                if (!$product) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Food item not found'
                    ], 404);
                }

                // Food Cart Check (Assuming cart works for food too or 0 for now)
                // For now, let's keep it 0 as user said "cart later"
                $productExistsInCart = 0;

                $formattedVariants = $product->variants->map(function ($variant) {
                    $images = $variant->images->map(function ($img) {
                        return asset('storage/' . $img->image);
                    })->values();

                    return [
                        'variant_id' => $variant->id,
                        'price' => $variant->selling_price,
                        'mrp' => $variant->mrp,
                        'quantity' => $variant->quantity,
                        'unit' => $variant->unit,
                        'stock' => $variant->stock,
                        'available' => $variant->available,
                        'images' => $images
                    ];
                });

                $firstVariant = $formattedVariants->first();

                $data = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'brand' => $product->vendor->shop ?? 'UKS FOOD',
                    'description' => $product->description,
                    'category' => $product->menu->name ?? null,
                    'price' => $firstVariant['price'] ?? 0,
                    'originalPrice' => $firstVariant['mrp'] ?? 0,
                    'image' => $firstVariant['images'][0] ?? null,
                    'images' => $firstVariant['images'] ?? [],
                    'rating' => 4.5,
                    'rating_count' => 150,
                    'variants' => $formattedVariants,
                    'open_box_allowed' => 0,
                    'product_exists_in_cart' => $productExistsInCart,
                    'type' => 'food',
                ];
            } else {
                $product = Grocery::with([
                    'category',
                    'variants.images',
                    'variants.grocery',
                    'vendor'
                ])
                    ->withAvg('ratings as avg_rating', 'rating')
                    ->withCount('ratings')
                    ->where('admin_profit_percent', '>', 0)
                    ->find($id);

                if (!$product) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Product not found'
                    ], 404);
                }

                // ✅ Check grocery exists in cart
                $productExistsInCart = 0;
                if ($customer) {
                    $productExistsInCart = Cart::where([
                        'customer_id' => $customer->id,
                        'grocery_id' => $product->id
                    ])->exists() ? 1 : 0;
                }

                // Format variants
                $formattedVariants = $product->variants->map(function ($variant) {
                    $images = $variant->images->map(function ($img) {
                        return asset('storage/' . $img->image);
                    })->values();

                    return [
                        'variant_id' => $variant->id,
                        'price' => $variant->selling_price,
                        'mrp' => $variant->mrp,
                        'quantity' => $variant->quantity,
                        'unit' => $variant->unit,
                        'stock' => $variant->stock,
                        'images' => $images
                    ];
                });

                $firstVariant = $formattedVariants->first();

                $data = [
                    'id' => $product->id,
                    'name' => $product->product_name,
                    'brand' => $product->vendor->shop ?? 'UKS BAZAR',
                    'description' => $product->description,
                    'category' => $product->category->category ?? null,
                    'price' => $firstVariant['price'] ?? 0,
                    'originalPrice' => $firstVariant['mrp'] ?? 0,
                    'image' => $firstVariant['images'][0] ?? null,
                    'images' => $firstVariant['images'] ?? [],
                    'rating' => round($product->avg_rating ?? 0, 1),
                    'rating_count' => $product->ratings_count ?? 0,
                    'variants' => $formattedVariants,
                    'open_box_allowed' => $product->open_box_allowed,
                    'product_exists_in_cart' => $productExistsInCart,
                    'type' => 'ecommerce',
                ];
            }

            return response()->json([
                'status' => true,
                'message' => 'Product details fetched successfully',
                'data' => $data
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function addRating(Request $request)
    {
        try {
            $customer = $request->user();
            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }

            $type = $request->input('type', 'ecommerce');

            // Validation
            if ($type === 'food') {
                $request->validate([
                    'food_item_id' => 'required|exists:food_items,id',
                    'rating' => 'required|integer|min:1|max:5',
                    'review' => 'nullable|string|max:500'
                ]);
            } else {
                $request->validate([
                    'grocery_id' => 'required|exists:groceries,id',
                    'rating' => 'required|integer|min:1|max:5',
                    'review' => 'nullable|string|max:500'
                ]);
            }

            // Update or Create Rating
            $match = [
                'customer_id' => $customer->id,
                'type' => $type
            ];

            if ($type === 'food') {
                $match['food_item_id'] = $request->food_item_id;
            } else {
                $match['grocery_id'] = $request->grocery_id;
            }

            ProductRating::updateOrCreate(
                $match,
                [
                    'rating' => $request->rating,
                    'review' => $request->review
                ]
            );
            return response()->json([
                'status' => true,
                'message' => 'Rating submitted successfully.'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function fetchProductRatings(Request $request)
    {
        try {
            $id = $request->id;
            $type = $request->query('type', 'ecommerce');

            $query = ProductRating::with('customer:id,name')->where('type', $type);

            if ($type === 'food') {
                $query->where('food_item_id', $id);
            } else {
                $query->where('grocery_id', $id);
            }

            $ratings = $query->latest()->get()->map(function ($rating) {
                return [
                    'id' => $rating->id,
                    'customer_name' => $rating->customer->name ?? 'Anonymous',
                    'rating' => $rating->rating,
                    'review' => $rating->review,
                    'created_at' => $rating->created_at ? $rating->created_at->format('M d, Y') : ''
                ];
            });

            $totalRatings = $ratings->count();
            $averageRating = $totalRatings > 0 ? round($ratings->avg('rating'), 1) : 0;
            
            $ratingCounts = [
                5 => $ratings->where('rating', 5)->count(),
                4 => $ratings->where('rating', 4)->count(),
                3 => $ratings->where('rating', 3)->count(),
                2 => $ratings->where('rating', 2)->count(),
                1 => $ratings->where('rating', 1)->count(),
            ];

            return response()->json([
                'status' => true,
                'message' => 'Ratings fetched successfully.',
                'data' => $ratings,
                'stats' => [
                    'total' => $totalRatings,
                    'average' => $averageRating,
                    'breakdown' => $ratingCounts
                ]
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function addToCart(Request $request)
    {
        try {
            $customer = $request->user();

            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }

            // ✅ Validation
            $request->validate([
                'grocery_id' => 'nullable|exists:groceries,id',
                'food_item_id' => 'nullable|exists:food_items,id',
                'food_addon_id' => 'nullable|exists:food_addons,id',
                'variant_id' => 'nullable|integer',
                'quantity' => 'required|integer|min:1|max:100'
            ], [
                'quantity.required' => 'Quantity is required.',
                'quantity.integer' => 'Quantity must be a number.',
                'quantity.min' => 'Minimum quantity must be 1.',
                'quantity.max' => 'Maximum quantity limit exceeded.'
            ]);

            // Determine item type
            $isAddon = $request->filled('food_addon_id');
            $isFood = !$isAddon && $request->filled('food_item_id');
            $id = $isAddon ? null : ($isFood ? $request->food_item_id : $request->grocery_id);

            if (!$isAddon && !$id) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product ID is required.'
                ], 400);
            }

            // ✅ Check variant belongs to item (if not an addon)
            $variant = null;
            $addon = null;

            if ($isAddon) {
                $addonId = $request->input('food_addon_id');
                $addon = \App\Models\FoodAddon::with('images')->find($addonId);
                if (!$addon) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Invalid food addon.'
                    ], 400);
                }

                // Single Vendor Check for Addon
                $newVendorId = $addon->vendor_id;
                $existingFoodVendorId = Cart::join('food_items', 'carts.food_item_id', '=', 'food_items.id')
                    ->where('carts.customer_id', $customer->id)
                    ->whereNotNull('carts.food_item_id')
                    ->value('food_items.vendor_id');

                if (!$existingFoodVendorId) {
                    $existingFoodVendorId = Cart::join('food_addons', 'carts.food_addon_id', '=', 'food_addons.id')
                        ->where('carts.customer_id', $customer->id)
                        ->whereNotNull('carts.food_addon_id')
                        ->value('food_addons.vendor_id');
                }

                if ($existingFoodVendorId && $existingFoodVendorId != $newVendorId) {
                    if ($request->boolean('force_clear')) {
                        Cart::where('customer_id', $customer->id)
                            ->where(function ($q) {
                                $q->whereNotNull('food_item_id')->orWhereNotNull('food_addon_id');
                            })
                            ->delete();
                    } else {
                        return response()->json([
                            'status' => false,
                            'error_code' => 'VENDOR_MISMATCH',
                            'message' => 'Your cart contains items from another restaurant. Discard cart and add this item?'
                        ], 409);
                    }
                }
            } else {
                if ($isFood) {
                    $variant = FoodVariant::where([
                        'id' => $request->variant_id,
                        'food_id' => $id
                    ])->first();
                } else {
                    $variant = GroceryVariant::where([
                        'id' => $request->variant_id,
                        'grocery_id' => $id
                    ])->first();
                }

                if (!$variant) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Invalid product variant.'
                    ], 400);
                }

                // ✅ Single Vendor Check for Food Item
                if ($isFood) {
                    $foodItem = FoodItem::find($id);
                    $newVendorId = $foodItem->vendor_id;

                    $existingFoodVendorId = Cart::join('food_items', 'carts.food_item_id', '=', 'food_items.id')
                        ->where('carts.customer_id', $customer->id)
                        ->whereNotNull('carts.food_item_id')
                        ->value('food_items.vendor_id');

                    if (!$existingFoodVendorId) {
                        $existingFoodVendorId = Cart::join('food_addons', 'carts.food_addon_id', '=', 'food_addons.id')
                            ->where('carts.customer_id', $customer->id)
                            ->whereNotNull('carts.food_addon_id')
                            ->value('food_addons.vendor_id');
                    }

                    if ($existingFoodVendorId && $existingFoodVendorId != $newVendorId) {
                        if ($request->boolean('force_clear')) {
                            Cart::where('customer_id', $customer->id)
                                ->where(function ($q) {
                                    $q->whereNotNull('food_item_id')->orWhereNotNull('food_addon_id');
                                })
                                ->delete();
                        } else {
                            return response()->json([
                                'status' => false,
                                'error_code' => 'VENDOR_MISMATCH',
                                'message' => 'Your cart contains items from another restaurant. Discard cart and add this item?'
                            ], 409);
                        }
                    }
                }
            }

            // ✅ Check already exists in cart
            $cartQuery = Cart::where('customer_id', $customer->id);
            if ($isAddon) {
                $cartQuery->where('food_addon_id', $request->input('food_addon_id'));
            } else {
                $cartQuery->where('variant_id', $request->variant_id)
                    ->where('food_item_id', $isFood ? $id : null)
                    ->where('grocery_id', $isFood ? null : $id);
            }

            $cartExists = $cartQuery->exists();

            if ($cartExists) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product already in your cart.'
                ], 400);
            }

            // ✅ Get Price
            if ($isAddon) {
                $price = (float) $addon->price;
            } else {
                $price = (float) $variant->selling_price;
            }
            $total = $price * $request->quantity;

            // ✅ Create Cart
            Cart::create([
                'customer_id' => $customer->id,
                'grocery_id' => (!$isAddon && !$isFood) ? $id : null,
                'food_item_id' => (!$isAddon && $isFood) ? $id : null,
                'food_addon_id' => $isAddon ? $request->input('food_addon_id') : null,
                'variant_id' => $isAddon ? null : $request->variant_id,
                'quantity' => $request->quantity,
                'price' => $price,
                'total_price' => $total,
                'type' => ($isAddon || $isFood) ? 'food' : 'ecommerce'
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Product added to cart successfully.'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function removeCart(Request $request)
    {
        try {
            // Get logged-in user
            $customer = $request->user();
            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }
            // Validation
            $request->validate([
                'cart_id' => 'required|exists:carts,id'
            ], [
                'cart_id.required' => 'Cart ID is required.',
                'cart_id.exists' => 'Cart item not found.'

            ]);

            // Find cart item
            $cart = Cart::where('id', $request->cart_id)->where('customer_id', $customer->id)->first();
            if (!$cart) {
                return response()->json([
                    'status' => false,
                    'message' => 'Cart item not found for this user.'
                ], 404);
            }
            // Delete cart item
            $cart->delete();

            return response()->json([
                'status' => true,
                'message' => 'Cart item removed successfully.',
                'cart_data' => $this->getCartData($customer, $request->type)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }


    public function cartList(Request $request)
    {
        try {
            $customer = $request->user();
            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Cart list fetched successfully',
                ...$this->getCartData($customer, $request->type)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while fetching the cart.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateCart(Request $request)
    {
        try {

            $customer = $request->user();

            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }

            // ✅ Validation
            $request->validate([
                'cart_id' => 'required|exists:carts,id',
                'action' => 'required|in:increase,decrease'
            ], [
                'cart_id.required' => 'Cart ID is required.',
                'cart_id.exists' => 'Cart item not found.',
                'action.required' => 'Action is required.',
                'action.in' => 'Invalid action type.'
            ]);

            // Get Cart
            $cart = Cart::with(['variant', 'foodVariant', 'foodAddon'])
                ->where('id', $request->cart_id)
                ->where('customer_id', $customer->id)
                ->first();

            if (!$cart) {
                return response()->json([
                    'status' => false,
                    'message' => 'Cart item not found.'
                ], 404);
            }

            // ✅ Increase Quantity
            if ($request->action == 'increase') {
                if ($cart->quantity >= 100) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Maximum quantity limit reached.'
                    ]);
                }
                $cart->quantity += 1;
            }

            // ✅ Decrease Quantity
            if ($request->action == 'decrease') {
                $cart->quantity -= 1;
                // If quantity becomes 0 → Delete
                if ($cart->quantity <= 0) {
                    $cart->delete();
                    return response()->json([
                        'status' => true,
                        'message' => 'Cart item removed successfully.',
                        'cart_data' => $this->getCartData($customer, $request->type)
                    ]);
                }
            }

            // Update price and total
            $price = 0;
            if ($cart->food_addon_id && $cart->foodAddon) {
                $price = (float) $cart->foodAddon->price;
            } elseif ($cart->food_item_id && $cart->foodVariant) {
                $price = (float) $cart->foodVariant->selling_price;
            } elseif ($cart->grocery_id && $cart->variant) {
                $price = (float) $cart->variant->selling_price;
            }


            if ($price > 0) {
                $cart->price = $price;
            }

            $cart->total_price = $cart->price * $cart->quantity;
            $cart->save();

            return response()->json([
                'status' => true,
                'message' => 'Cart updated successfully.',
                'quantity' => $cart->quantity,
                'cart_data' => $this->getCartData($customer, $request->type)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    private function getCartData($customer, $type = null)
    {
        // 1. Fetch Cart Items with Relationships
        $query = Cart::with(['grocery', 'variant.images', 'foodItem', 'foodVariant.images', 'foodAddon.images'])
            ->where('customer_id', $customer->id);

        if ($type === 'food' || $type === 'ecommerce') {
            $query->where('type', $type);
        }

        $cartItems = $query->get();

        // 2. Format Cart Items
        $formattedItems = $cartItems->map(function ($cart) {
            $isFood = (bool) $cart->food_item_id;
            $isAddon = (bool) $cart->food_addon_id;

            if ($isAddon) {
                $addon = $cart->foodAddon;
                $name = $addon->name ?? 'Addon';
                $unitPrice = (float) ($addon->price ?? $cart->price);
                $images = optional($addon)->images ? $addon->images->map(fn($img) => asset('storage/' . $img->image)) : collect();
                $type = 'food';
            } elseif ($isFood) {
                $item = $cart->foodItem;
                $variant = $cart->foodVariant;
                $name = $item->name ?? null;
                $unitPrice = (float) ($variant->selling_price ?? $cart->price);
                $images = optional($variant)->images ? $variant->images->map(fn($img) => asset('storage/' . $img->image)) : collect();
                $type = 'food';
            } else {
                $item = $cart->grocery;
                $variant = $cart->variant;
                $name = $item->product_name ?? null;
                $unitPrice = (float) ($variant->selling_price ?? $cart->price);
                $images = optional($variant)->images ? $variant->images->map(fn($img) => asset('storage/' . $img->image)) : collect();
                $type = 'ecommerce';
            }

            return [
                'cart_id' => $cart->id,
                'grocery_id' => $cart->grocery_id,
                'food_item_id' => $cart->food_item_id,
                'food_addon_id' => $cart->food_addon_id,
                'variant_id' => $cart->variant_id,
                'name' => $name,
                'price' => $unitPrice,
                'quantity' => (int) $cart->quantity,
                'total_price' => (float) ($unitPrice * $cart->quantity),
                'image' => $images->first(),
                'images' => $images->values(),
                'type' => $type,
                'stock' => !$isFood && !$isAddon ? (int) ($variant->stock ?? 0) : null,
                'available' => ($isFood || $isAddon) ? (int) ($isAddon ? ($addon->available ?? 1) : ($variant->available ?? 0)) : null,
            ];
        });

        // 2.5 Fetch Addons for Food items (Single Vendor Policy)
        $addons = [];
        $foodItemInCart = $cartItems->whereNotNull('food_item_id')->first();

        if ($foodItemInCart && $foodItemInCart->foodItem) {
            $vendorId = $foodItemInCart->foodItem->vendor_id;
            $vendorAddons = \App\Models\FoodAddon::with('images')
                ->where('vendor_id', $vendorId)
                ->where('status', 1)
                ->get();

            $addons = $vendorAddons->map(function ($addon) {
                $images = $addon->images->map(fn($img) => asset('storage/' . $img->image));
                return [
                    'id' => $addon->id,
                    'name' => $addon->name,
                    'price' => (float) $addon->price,
                    'image' => $images->first(),
                    'type' => 'food_addon',
                    'available' => (int) ($addon->available ?? 1),
                ];
            });
        }

        // 3. Check for Product Offers (Category-specific)
        $freeItems = [];

        if ($type !== 'food') {
            // Group ecommerce items by category and calculate subtotals
            $categoryTotals = $cartItems->filter(function ($cart) {
                return $cart->type === 'ecommerce' && $cart->grocery_id;
            })->groupBy(function ($cart) {
                return $cart->grocery->category_id;
            })->map(function ($items) {
                return $items->sum('total_price');
            });

            foreach ($categoryTotals as $categoryId => $subtotal) {
                $offer = ProductOffer::with(['freeProduct', 'freeVariant.images'])
                    ->where('status', 1)
                    ->where('grocery_cat_id', $categoryId)
                    ->where('min_amount', '<=', $subtotal)
                    ->orderByDesc('min_amount')
                    ->first();

                if ($offer && $offer->freeVariant) {
                    $offerImages = $offer->freeVariant->images->map(fn($img) => asset('storage/' . $img->image));

                    $freeItems[] = [
                        'grocery_id' => $offer->free_grocery_id,
                        'variant_id' => $offer->free_variant_id,
                        'name' => $offer->title ?? 'Free Gift',
                        'price' => 0,
                        'quantity' => $offer->free_quantity,
                        'image' => $offerImages->first(),
                        'images' => $offerImages->values(),
                        'is_free_item' => 1,
                        'category_id' => $categoryId
                    ];
                }
            }

            // Also check for a general offer (no specific category) based on total ecommerce spend as a fallback or secondary reward
            $ecommerceTotal = $categoryTotals->sum();
            $generalOffer = ProductOffer::with(['freeProduct', 'freeVariant.images'])
                ->where('status', 1)
                ->whereNull('grocery_cat_id')
                ->where('min_amount', '<=', $ecommerceTotal)
                ->orderByDesc('min_amount')
                ->first();

            if ($generalOffer && $generalOffer->freeVariant) {
                $offerImages = $generalOffer->freeVariant->images->map(fn($img) => asset('storage/' . $img->image));
                $freeItems[] = [
                    'grocery_id' => $generalOffer->free_grocery_id,
                    'variant_id' => $generalOffer->free_variant_id,
                    'name' => $generalOffer->title ?? 'Free Gift',
                    'price' => 0,
                    'quantity' => $generalOffer->free_quantity,
                    'image' => $offerImages->first(),
                    'images' => $offerImages->values(),
                    'is_free_item' => 1,
                    'category_id' => null
                ];
            }
        }

        $cartTotal = $formattedItems->sum('total_price');

        return [
            'cart_total' => (float) $cartTotal,
            'free_item' => count($freeItems) > 0 ? $freeItems[0] : null, // Fallback for old frontend
            'free_items' => $freeItems, // Array for new frontend
            'addons' => $addons,
            'data' => $formattedItems
        ];
    }


    public function addAddress(Request $request)
    {
        try {
            $customer = $request->user();
            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }

            $request->validate([
                'full_name' => 'required|string|max:100',
                'phone' => 'required|digits:10',
                'street_address' => 'required|string',
                'city' => 'required|string|max:100',
                'state' => 'required|string|max:100',
                'zip_code' => 'required|digits:6',
                'address_type' => 'required|in:home,work,other',
                'latitude' => 'required|string',
                'longitude' => 'required|string'
            ]);
            
            // Check if pincode is serviceable
            $pincodeExists = Pincode::where('pincode', $request->zip_code)->exists();
            if (!$pincodeExists) {
                return response()->json([
                    'status' => false,
                    'message' => 'This pincode is not deliverable. Please provide a serviceable location.'
                ], 400);
            }
            
            // Check if user already has 5 addresses
            $addressCount = Address::where('customer_id', $customer->id)->count();
            if ($addressCount >= 5) {
                return response()->json([
                    'status' => false,
                    'message' => 'You can only add up to 5 addresses. Please delete an existing address to add a new one.'
                ], 400);
            }

            Address::create([
                'customer_id' => $customer->id,
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'street_address' => $request->street_address,
                'city' => $request->city,
                'state' => $request->state,
                'zip_code' => $request->zip_code,
                'address_type' => $request->address_type,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Address added successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function addressList(Request $request)
    {
        try {

            $customer = $request->user();

            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }

            $addresses = Address::where(
                'customer_id',
                $customer->id
            )
                ->latest()
                ->get();

            return response()->json([
                'status' => true,
                'message' => 'Address list fetched successfully',
                'data' => $addresses
            ]);
        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function addressDetails($id, Request $request)
    {
        try {
            $customer = $request->user();
            $address = Address::where('id', $id)->where('customer_id', $customer->id)->first();
            if (!$address) {
                return response()->json([
                    'status' => false,
                    'message' => 'Address not found'
                ], 404);
            }
            return response()->json([
                'status' => true,
                'message' => 'Address details fetched successfully',
                'data' => $address
            ]);
        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function updateAddress(Request $request)
    {
        try {
            $customer = $request->user();
            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }

            $request->validate([
                'address_id' => 'required|exists:addresses,id',
                'full_name' => 'required|string|max:100',
                'phone' => 'required|digits:10',
                'street_address' => 'required|string',
                'city' => 'required|string|max:100',
                'state' => 'required|string|max:100',
                'zip_code' => 'required|digits:6',
                'address_type' =>
                    'required|in:home,work,other',
                'latitude' => 'required|string',
                'longitude' => 'required|string'
            ]);

            $address = Address::where('id', $request->address_id)
                ->where('customer_id', $customer->id)
                ->first();

            if (!$address) {
                return response()->json([
                    'status' => false,
                    'message' => 'Address not found'
                ], 404);
            }

            $address->update([
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'street_address' => $request->street_address,
                'city' => $request->city,
                'state' => $request->state,
                'zip_code' => $request->zip_code,
                'address_type' => $request->address_type,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Address updated successfully'
            ]);
        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function deleteAddress($id, Request $request)
    {
        try {
            $customer = $request->user();
            $address = Address::where('id', $id)
                ->where('customer_id', $customer->id)
                ->first();

            if (!$address) {
                return response()->json([
                    'status' => false,
                    'message' => 'Address not found'
                ], 404);
            }

            $address->delete();
            return response()->json([
                'status' => true,
                'message' => 'Address deleted successfully'
            ]);
        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }


    public function logActivity(Request $request)
    {
        try {
            $customer = Auth::guard('sanctum')->user();
            $sessionId = $request->header('X-Session-ID');

            $request->validate([
                'grocery_id' => 'required|exists:groceries,id',
                'activity_type' => 'required|in:view,cart_add,purchase',
            ]);

            $product = Grocery::find($request->grocery_id);

            // Map scores
            $scores = [
                'view' => 1,
                'cart_add' => 5,
                'purchase' => 10
            ];

            CustomerActivity::create([
                'customer_id' => $customer ? $customer->id : null,
                'session_id' => $sessionId,
                'grocery_id' => $request->grocery_id,
                'category_id' => $product->category_id,
                'subcategory_id' => $product->subcategory_id,
                'activity_type' => $request->activity_type,
                'score' => $scores[$request->activity_type] ?? 1,
            ]);

            return response()->json(['status' => true, 'message' => 'Activity logged']);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    public function getSuggestedProducts(Request $request)
    {
        try {
            $customer = Auth::guard('sanctum')->user();
            $sessionId = $request->header('X-Session-ID');

            // 1. Find user's top categories based on activity scores
            $topCategoryIds = CustomerActivity::where(function ($query) use ($customer, $sessionId) {
                if ($customer)
                    $query->where('customer_id', $customer->id);
                if ($sessionId)
                    $query->orWhere('session_id', $sessionId);
            })
                ->select('category_id', DB::raw('SUM(score) as total_score'))
                ->groupBy('category_id')
                ->orderByDesc('total_score')
                ->limit(3)
                ->pluck('category_id');

            // 2. Find specific products user interacted with
            $interactedProductIds = CustomerActivity::where(function ($query) use ($customer, $sessionId) {
                if ($customer)
                    $query->where('customer_id', $customer->id);
                if ($sessionId)
                    $query->orWhere('session_id', $sessionId);
            })
                ->select('grocery_id', DB::raw('SUM(score) as total_score'))
                ->groupBy('grocery_id')
                ->orderByDesc('total_score')
                ->limit(10)
                ->pluck('grocery_id');

            // 3. Fetch products: Interacted ones first, then others from top categories
            $suggestedProducts = Grocery::with(['category', 'variants.images'])
                ->withAvg('ratings as avg_rating', 'rating')
                ->withCount('ratings')
                ->where(function ($query) use ($interactedProductIds, $topCategoryIds) {
                    $query->whereIn('id', $interactedProductIds)
                        ->orWhereIn('category_id', $topCategoryIds);
                })
                ->where('admin_profit_percent', '>', 0)
                ->limit(15)
                ->get();

            // If no history, just return top rated products
            if ($suggestedProducts->isEmpty()) {
                $suggestedProducts = Grocery::with(['category', 'variants.images'])
                    ->withAvg('ratings as avg_rating', 'rating')
                    ->withCount('ratings')
                    ->where('admin_profit_percent', '>', 0)
                    ->orderByDesc('avg_rating')
                    ->limit(10)
                    ->get();
            }

            $data = $suggestedProducts->map(function ($product) {
                $variant = $product->variants->first();
                if (!$variant)
                    return null;

                $images = $variant->images->map(fn($img) => asset('storage/' . $img->image))->values();

                return [
                    'id' => $product->id,
                    'variant_id' => $variant->id,
                    'name' => $product->product_name,
                    'brand' => 'UKS BAZAR',
                    'price' => $variant->selling_price,
                    'originalPrice' => $variant->mrp,
                    'description' => $product->description,
                    'category' => $product->category->category ?? null,
                    'image' => $images->first(),
                    'images' => $images,
                    'rating' => round($product->avg_rating ?? 0, 1),
                    'rating_count' => $product->ratings_count ?? 0,
                    'type' => 'ecommerce',
                    'stock' => (int) ($variant->stock ?? 0),
                ];
            })->filter()->values();

            return response()->json([
                'status' => true,
                'message' => 'Suggestions fetched successfully',
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Change Password
     */
    public function changePassword(Request $request)
    {
        try {
            $customer = $request->user();
            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }

            $request->validate([
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:8|confirmed',
            ]);

            // If user has a password set, verify it
            if ($customer->password && !Hash::check($request->current_password, $customer->password)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Current password does not match.'
                ], 400);
            }

            $customer->update([
                'password' => Hash::make($request->new_password)
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Password changed successfully.'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
