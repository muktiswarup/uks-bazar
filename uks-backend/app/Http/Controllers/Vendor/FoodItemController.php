<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\FoodMenu;
use Illuminate\Http\Request;
use App\Models\FoodItem;
use App\Models\FoodVariant;
use App\Models\FoodImage;
use Illuminate\Support\Facades\DB;
use App\Helpers\Helper;

class FoodItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $foodItems = FoodItem::with('variants.images')->where('vendor_id', auth('vendor')->user()->id)->get();
        return view('vendor.food_items.index', compact('foodItems'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $menus = FoodMenu::all();
        return view('vendor.food_items.create', compact('menus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validate the Request
        $request->validate([
            'food_menu_id'            => 'required|exists:food_menus,id',
            'name'                    => 'required|string|max:255',
            'description'             => 'nullable|string',
            'variants'                => 'required|array|min:1',
            'variants.*.unit'         => 'required|string',
            'variants.*.price'        => 'required|numeric|min:0',
            'variants.*.mrp'          => 'required|numeric|min:0',
            'variants.*.available'    => 'required|in:0,1',
            'variants.*.description'  => 'nullable|string',
            'variants.*.images'       => 'nullable|array',
            'variants.*.images.*'     => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        try {
            DB::beginTransaction();
            // 2. Create the Main Food Item
            $foodItem = FoodItem::create([
                'food_menu_id' => $request->food_menu_id,
                'vendor_id'    => auth('vendor')->user()->id,
                'name'         => $request->name,
                'description'  => $request->description,
                'min_qty'      => 0,
                'max_qty'      => 0,
                'status'       => 1,
            ]);

            // 3. Loop Through and Create Variants
            foreach ($request->variants as $variantData) {
                $variant = $foodItem->variants()->create([
                    'unit'        => $variantData['unit'],
                    'price'       => $variantData['price'],
                    'mrp'         => $variantData['mrp'],
                    'available'   => $variantData['available'],
                    'description' => $variantData['description'],
                    'quantity'    => 1,
                ]);

                // 4. Handle Multiple Images for this Variant
                if (isset($variantData['images']) && is_array($variantData['images'])) {
                    foreach ($variantData['images'] as $imageFile) {
                        $imagePath = Helper::uploadImage($imageFile, 'foods');
                        $variant->images()->create([
                            'image' => $imagePath,
                        ]);
                    }
                }
            }
            DB::commit();
            return redirect()->route('food-items.index')->with('success', 'Food item and variants created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Something went wrong while saving: ' . $e->getMessage());
        }
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $foodItem = FoodItem::with('variants.images')->where('id', $id)->where('vendor_id', auth('vendor')->user()->id)->firstOrFail();
        $menus = FoodMenu::all();
        return view('vendor.food_items.edit', compact('foodItem', 'menus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // 1. Validate the Request
        $request->validate([
            'food_menu_id'            => 'required|exists:food_menus,id',
            'name'                    => 'required|string|max:255',
            'description'             => 'nullable|string',
            'variants'                => 'required|array|min:1',
            'variants.*.id'           => 'nullable|exists:food_variants,id', // ID is present for existing variants
            'variants.*.unit'         => 'required|string',
            'variants.*.price'        => 'required|numeric|min:0',
            'variants.*.mrp'          => 'required|numeric|min:0',
            'variants.*.available'    => 'required|in:0,1',
            'variants.*.description'  => 'nullable|string',
            'variants.*.images'       => 'nullable|array',
            'variants.*.images.*'     => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        try {
            DB::beginTransaction();

            // 2. Find and Update the Main Food Item
            // Ensure the food item belongs to the logged-in vendor for security
            $foodItem = FoodItem::where('id', $id)
                ->where('vendor_id', auth('vendor')->user()->id)
                ->firstOrFail();

            $foodItem->update([
                'food_menu_id' => $request->food_menu_id,
                'name'         => $request->name,
                'description'  => $request->description,
            ]);

            // 3. Sync Variants
            $incomingVariantIds = [];

            foreach ($request->variants as $variantData) {
                if (isset($variantData['id'])) {
                    // Update Existing Variant
                    $variant = FoodVariant::findOrFail($variantData['id']);
                    $variant->update([
                        'unit'        => $variantData['unit'],
                        'price'       => $variantData['price'],
                        'mrp'         => $variantData['mrp'],
                        'available'   => $variantData['available'],
                        'description' => $variantData['description'] ?? null,
                    ]);
                    $incomingVariantIds[] = $variant->id;
                } else {
                    // Create New Variant (if user added one during edit)
                    $variant = $foodItem->variants()->create([
                        'unit'        => $variantData['unit'],
                        'price'       => $variantData['price'],
                        'mrp'         => $variantData['mrp'],
                        'available'   => $variantData['available'],
                        'description' => $variantData['description'] ?? null,
                        'quantity'    => 1,
                    ]);
                    $incomingVariantIds[] = $variant->id;
                }

                // 4. Handle Image Uploads for this Variant
                if (isset($variantData['images']) && is_array($variantData['images'])) {
                    foreach ($variantData['images'] as $imageFile) {
                        $imagePath = Helper::uploadImage($imageFile, 'foods');
                        $variant->images()->create([
                            'image' => $imagePath,
                        ]);
                    }
                }
            }

            // 5. Delete variants that were removed in the UI
            // Any variant currently in DB but NOT in the $incomingVariantIds array gets deleted
            $foodItem->variants()->whereNotIn('id', $incomingVariantIds)->get()->each->delete();
            DB::commit();
            return redirect()->route('food-items.index')->with('success', 'Food item updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
