<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\FoodAddon;
use App\Models\FoodAddonCategory;
use App\Models\FoodAddonImage;
use App\Helpers\Helper; // Ensure this matches your Helper's namespace
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FoodAddonController extends Controller
{
    /**
     * Display a listing of the addons.
     */
    public function index()
    {
        $vendorId = auth('vendor')->id();

        // Get addons belonging to this vendor's categories, with categories and images loaded
        $addons = FoodAddon::whereHas('category', function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId);
        })->with(['category', 'images'])->latest()->get();

        return view('vendor.addons.index', compact('addons'));
    }

    /**
     * Show the form for creating a new addon.
     */
    public function create()
    {
        $vendorId = auth('vendor')->id();
        // Only show active categories belonging to this vendor
        $categories = FoodAddonCategory::where('vendor_id', $vendorId)
            ->where('status', 1)
            ->get();

        return view('vendor.addons.create', compact('categories'));
    }

    /**
     * Store a newly created addon in storage.
     */
    public function store(Request $request)
    {

        Log::info("store method call");
        // 1. Validation
        $validated = $request->validate([
            'category_id' => 'required|exists:food_addon_categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'status'      => 'required|in:0,1',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:5048'
        ]);

        DB::beginTransaction();
        try {
            $vendorId = auth('vendor')->id();
            // 2. Security Check: Verify category belongs to vendor
            $category = FoodAddonCategory::where('vendor_id', $vendorId)->findOrFail($request->category_id);
            // 3. Create Addon
            $addon = FoodAddon::create([
                'vendor_id'         => $vendorId,
                'addon_category_id' => $category->id,
                'name'              => $request->name,
                'price'             => $request->price,
                'status'            => $request->status,
            ]);
            // 4. Handle Image Uploads
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $imageFile) {
                    $imagePath = Helper::uploadImage($imageFile, 'food_addons');
                    // Using relationship for cleaner insertion
                    $addon->images()->create([
                        'image' => $imagePath
                    ]);
                }
            }
            DB::commit();
            return redirect()->route('addons.index')->with('success', 'Addon created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
            return back()->withInput()->with('error', 'Something went wrong. Please try again.');
        }
    }

    /**
     * Show the form for editing the specified addon.
     */
    public function edit($id)
    {
        
        $vendorId = auth('vendor')->id();

        // Find addon and ensure it belongs to the vendor
        $addon = FoodAddon::whereHas('category', function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId);
        })->with('images')->findOrFail($id);

        $categories = FoodAddonCategory::where('vendor_id', $vendorId)
            ->where('status', 1)
            ->get();

        return view('vendor.addons.edit', compact('addon', 'categories'));
    }

    /**
     * Update the specified addon in storage.
     */
    public function update(Request $request, $id)
    {
         Log::info("update method call");
        // 1. Validation
        $request->validate([
            'category_id' => 'required|exists:food_addon_categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'status'      => 'required|in:0,1',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:5048'
        ]);

        DB::beginTransaction();

        try {
            $vendorId = auth('vendor')->id();
            $addon = FoodAddon::whereHas('category', function ($query) use ($vendorId) {
                $query->where('vendor_id', $vendorId);
            })->findOrFail($id);
            // 3. Verify the new category belongs to this vendor
            $category = FoodAddonCategory::where('vendor_id', $vendorId)->findOrFail($request->category_id);

            // 4. Update Addon details
            $addon->update([
                'addon_category_id' => $category->id,
                'name'              => $request->name,
                'price'             => $request->price,
                'status'            => $request->status,
            ]);
            Log::info("data", ["has_images" => $request->hasFile('images')]);
            // 5. Handle new images (adds to existing images)
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $imageFile) {
                    $imagePath = Helper::uploadImage($imageFile, 'food_addons');
                    $addon->images()->create([
                        'image' => $imagePath
                    ]);
                }
            }



            DB::commit();

            return redirect()->route('addons.index')->with('success', 'Addon updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Addon update failed', [
                'addon_id' => $id,
                'vendor_id' => auth('vendor')->id(),
                'message' => $e->getMessage()
            ]);
            return back()->withInput()->with('error', 'Update failed. Please try again.');
        }
    }

    /**
     * Remove the specified addon and its images.
     */
    public function destroy($id)
    {
        $vendorId = auth('vendor')->id();

        $addon = FoodAddon::whereHas('category', function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId);
        })->with('images')->findOrFail($id);

        // Delete physical image files from storage before deleting database records
        foreach ($addon->images as $img) {
            Storage::disk('public')->delete($img->image);
            $img->delete();
        }

        $addon->delete();

        return redirect()->route('addons.index')->with('success', 'Addon and its images deleted.');
    }

    /**
     * Delete a single image from an addon (Useful for the Edit page)
     */
    public function deleteImage($id)
    {
        $vendorId = auth('vendor')->id();
        // Ensure image belongs to an addon owned by this vendor
        $image = FoodAddonImage::whereHas('addon.category', function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId);
        })->findOrFail($id);
        // Remove from storage
        Storage::disk('public')->delete($image->image);
        // Remove from DB
        $image->delete();
        return back()->with('success', 'Image removed successfully.');
    }
}
