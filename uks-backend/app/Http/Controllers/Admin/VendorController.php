<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;

class VendorController extends Controller
{
    public function groceryVendors()
    {
        $vendors = Vendor::with('groceries')->withCount('groceries')->where('category', 'Grocery')->latest()->get();
        $category = "Grocery";
        return view('admin.vendors.index', compact('vendors', 'category'));
    }

    public function restaurantVendors()
    {
        $vendors = Vendor::with('foodItems')->withCount('foodItems')->where('category', 'Restaurant')->latest()->get();
        $category = "Restaurant";
        return view('admin.vendors.index', compact('vendors', 'category'));
    }

    public function changeStatus($id)
    {
        $vendor = Vendor::findOrFail($id);
        // Toggle Status
        $vendor->status = $vendor->status == 1 ? 0 : 1;
        $vendor->save();
        return redirect()->back()->with('success', 'Vendor status updated successfully.');
    }

    public function toggleAssignmentPermission($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->can_assign_driver = !$vendor->can_assign_driver;
        $vendor->save();
        return redirect()->back()->with('success', 'Vendor driver assignment permission updated successfully.');
    }

    public function show($type, $id)
    {
        $vendor = Vendor::findOrFail($id);
        return view('admin.vendors.show', compact('vendor', 'type'));
    }
}
