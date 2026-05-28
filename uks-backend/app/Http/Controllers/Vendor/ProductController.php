<?php

namespace App\Http\Controllers\Vendor;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Grocery;
use App\Models\GroceryCat;
use App\Models\GroceryImage;
use App\Models\GrocerySubCat;
use App\Models\GroceryVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $vendor = auth('vendor')->user();
        $vendorId = $vendor->id;
        $groceries = Grocery::with(['category', 'subcategory', 'variants.images'])->where('vendor_id', $vendorId)->latest()->get();
        return view('vendor.products.index', compact('groceries'));
    }

    public function create()
    {
        $categories = GroceryCat::get();
        return view('vendor.products.create', compact('categories'));
    }

    public function getSubcategories($id)
    {
        $subCategories = GrocerySubCat::where('category_id', $id)->get();
        return response()->json($subCategories);
    }

    public function store(Request $request)
    {
        // 1. Validation
        $request->validate([
            'product_name'   => 'required|string|max:255',
            'category_id'    => 'required|integer',
            'subcategory_id' => 'required|integer',
            'price'          => 'required|array',
            'price.*'        => 'required|numeric',
            'mrp'            => 'required|array',
            'quantity'       => 'required|array',
            'unit'           => 'required|array',
            'stock'          => 'required|array',
            'images'         => 'nullable|array',
            'images.*'       => 'image',
        ]);

        try {

            DB::beginTransaction();

            // 2. Insert into groceries table
            $grocery = new Grocery();
            $grocery->vendor_id            = auth('vendor')->id();
            $grocery->category_id          = $request->category_id;
            $grocery->subcategory_id       = $request->subcategory_id;
            $grocery->product_name         = $request->product_name;
            $grocery->description          = $request->description;
            $grocery->min_qty              = $request->min_qty ?? 1;
            $grocery->max_qty              = $request->max_qty ?? 10;
            $grocery->admin_profit_percent = 0;
            $grocery->offer_percent        = 0;
            $grocery->delivery_charge      = 0;
            $grocery->open_box_allowed     = 1;
            $grocery->save();

            // 3. Insert Variants
            $firstVariantId = null;

            foreach ($request->price as $index => $priceValue) {

                $variant = new GroceryVariant();
                $variant->grocery_id = $grocery->id;
                $variant->price      = $priceValue;
                $variant->mrp        = $request->mrp[$index];
                $variant->quantity   = $request->quantity[$index];
                $variant->unit       = $request->unit[$index];
                $variant->stock      = $request->stock[$index];
                $variant->is_open_box = isset($request->is_open_box[$index]) ? $request->is_open_box[$index] : 0;
                $variant->available  = 'Available';
                $variant->no_return  = 1;
                $variant->save();

                // Store first variant id
                if ($index === 0) {
                    $firstVariantId = $variant->id;
                }
            }

            // 4. Upload Images Using Helper Function
            if ($request->hasFile('images') && $firstVariantId) {
                foreach ($request->file('images') as $imageFile) {
                    $imagePath = Helper::uploadImage($imageFile, 'groceries');
                    $groceryImage = new GroceryImage();
                    $groceryImage->grocery_variant_id = $firstVariantId;
                    $groceryImage->image              = $imagePath;
                    $groceryImage->save();
                }
            }

            DB::commit();

            return redirect()->route('products.index')->with('success', 'Product and Variants added successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Something went wrong! ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $vendor = auth('vendor')->user();
        $grocery = Grocery::with(['variants.images'])->where('vendor_id', $vendor->id)->findOrFail($id);
        $categories = GroceryCat::get();
        $subCategories = GrocerySubCat::where('category_id', $grocery->category_id)->get();
        return view('vendor.products.edit', compact('categories', 'grocery', 'subCategories'));
    }

    public function update(Request $request, $id)
    {
        $vendor = auth('vendor')->user();
        $grocery = Grocery::where('vendor_id', $vendor->id)->findOrFail($id);

        $request->validate([
            'product_name'   => 'required|string|max:255',
            'category_id'    => 'required|integer',
            'subcategory_id' => 'nullable|integer',
            'price'          => 'required|array',
            'price.*'        => 'required|numeric',
            'mrp'            => 'required|array',
            'quantity'       => 'required|array',
            'unit'           => 'required|array',
            'stock'          => 'required|array',
            'images'         => 'nullable|array',
            'images.*'       => 'image',
        ]);

        try {
            DB::beginTransaction();

            $grocery->category_id          = $request->category_id;
            $grocery->subcategory_id       = $request->subcategory_id;
            $grocery->product_name         = $request->product_name;
            $grocery->description          = $request->description;
            $grocery->min_qty              = $request->min_qty ?? 1;
            $grocery->max_qty              = $request->max_qty ?? 10;
            $grocery->save();

            $existingVariantIds = $grocery->variants()->pluck('id')->toArray();
            $requestedVariantIds = $request->variant_id ?? [];

            // Delete variants that are not in the request
            $variantsToDelete = array_diff($existingVariantIds, $requestedVariantIds);
            if (!empty($variantsToDelete)) {
                GroceryVariant::whereIn('id', $variantsToDelete)->delete();
            }

            $firstVariantId = null;

            foreach ($request->price as $index => $priceValue) {
                $variantId = $requestedVariantIds[$index] ?? null;

                if ($variantId && in_array($variantId, $existingVariantIds)) {
                    $variant = GroceryVariant::find($variantId);
                } else {
                    $variant = new GroceryVariant();
                    $variant->grocery_id = $grocery->id;
                    $variant->available  = 'Available';
                    $variant->no_return  = 1;
                }

                $variant->price      = $priceValue;
                $variant->mrp        = $request->mrp[$index];
                $variant->quantity   = $request->quantity[$index];
                $variant->unit       = $request->unit[$index];
                $variant->stock      = $request->stock[$index];
                $variant->is_open_box = isset($request->is_open_box[$index]) ? $request->is_open_box[$index] : 0;
                $variant->save();

                if ($index === 0) {
                    $firstVariantId = $variant->id;
                }
            }

            // Upload New Images
            if ($request->hasFile('images') && $firstVariantId) {
                // Determine whether to delete old images or keep them. We'll simply append new ones or just delete old ones.
                // For simplicity, let's delete old ones if new ones are uploaded.
                GroceryImage::whereHas('variant', function($q) use ($grocery) {
                    $q->where('grocery_id', $grocery->id);
                })->delete();

                foreach ($request->file('images') as $imageFile) {
                    $imagePath = Helper::uploadImage($imageFile, 'groceries');
                    $groceryImage = new GroceryImage();
                    $groceryImage->grocery_variant_id = $firstVariantId;
                    $groceryImage->image              = $imagePath;
                    $groceryImage->save();
                }
            }

            DB::commit();

            return redirect()->route('products.index')->with('success', 'Product and Variants updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Something went wrong! ' . $e->getMessage());
        }
    }
}
