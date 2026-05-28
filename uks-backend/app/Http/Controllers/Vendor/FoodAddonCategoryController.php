<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\FoodAddonCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FoodAddonCategoryController extends Controller
{
    public function index()
    {
        $vendorId = auth('vendor')->id();
        $addonCategories = FoodAddonCategory::where('vendor_id', $vendorId)->latest()->get();
        return view('vendor.addon-categories.index', compact('addonCategories'));
    }
    public function create()
    {
        return view('vendor.addon-categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'min_select' => 'required|integer|min:0',
            'max_select' => 'required|integer|min:1|gte:min_select',
            'status'     => 'required|in:0,1',
        ], [
            'max_select.gte' => 'The maximum selection cannot be less than the minimum selection.',
        ]);
        try {
            $addonCategory = new FoodAddonCategory();
            $addonCategory->vendor_id = Auth::guard('vendor')->id();
            $addonCategory->name       = $request->name;
            $addonCategory->min_select = $request->min_select;
            $addonCategory->max_select = $request->max_select;
            $addonCategory->status     = $request->status;
            $addonCategory->save();
            return redirect()->route('addon-categories.index')->with('success', 'Addon Category created successfully!');
        } catch (\Exception $e) {
            // dd($e->getMessage());
            return back()->withInput()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function edit($id)
    {
        $vendorId = auth('vendor')->id();
        $addonCategory = FoodAddonCategory::where('vendor_id', $vendorId)->findOrFail($id);
        return view('vendor.addon-categories.edit', compact('addonCategory'));
    }

    public function update(Request $request, $id)
    {
        // 1. Validate the data
        $request->validate([
            'name'       => 'required|string|max:255',
            'min_select' => 'required|integer|min:0',
            'max_select' => 'required|integer|min:1|gte:min_select',
            'status'     => 'required|in:0,1',
        ]);
        $vendorId = auth('vendor')->id();
        // 2. Find and Update
        $addonCategory = FoodAddonCategory::where('vendor_id', $vendorId)->findOrFail($id);

        $addonCategory->update([
            'name'       => $request->name,
            'min_select' => $request->min_select,
            'max_select' => $request->max_select,
            'status'     => $request->status,
        ]);

        // 3. Redirect
        return redirect()->route('addon-categories.index')->with('success', 'Addon Category updated successfully!');
    }

}
