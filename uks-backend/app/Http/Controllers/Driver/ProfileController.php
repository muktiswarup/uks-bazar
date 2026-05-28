<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function index()
    {
        $driver = Auth::guard('driver')->user();
        return view('driver.profile.index', compact('driver'));
    }

    /**
     * Update Driver Personal and Bank Details
     */
    public function update(Request $request)
    {
        $driver = Auth::guard('driver')->user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'mail'     => 'required|email|unique:drivers,mail,' . $driver->id,
            'address'  => 'required|string',
            'gender'   => 'required|in:Male,Female,Other',
            'state'    => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'pincode'  => 'required|digits:6',
            'bank'     => 'required|string|max:255',
            'ifsc'     => 'required|string|max:11',
        ]);

        $driver->update($request->only([
            'name', 'mail', 'address', 'gender', 'state', 'district', 'pincode', 'bank', 'ifsc'
        ]));

        return back()->with('success', 'Profile details updated successfully.');
    }

    /**
     * Update Driver KYC Documents
     */
    public function updateDocuments(Request $request)
    {
        $driver = Auth::guard('driver')->user();

        $request->validate([
            'aadhar_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'pan_image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'dl_image'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $documentFields = ['aadhar_image', 'pan_image', 'dl_image'];
        $updated = false;

        foreach ($documentFields as $field) {
            if ($request->hasFile($field)) {
                // Delete old image if exists using Helper
                if ($driver->$field) {
                    Helper::deleteImage($driver->$field);
                }
                
                // Upload new image
                $driver->$field = Helper::uploadImage($request->file($field), 'drivers/documents');
                $updated = true;
            }
        }

        if ($updated) {
            $driver->save();
            return back()->with('success', 'KYC documents updated successfully.');
        }

        return back()->with('warning', 'Please select at least one document to update.');
    }
}
