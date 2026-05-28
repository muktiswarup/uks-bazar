<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Helpers\Helper;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->get();
        return view('admin.banner.index',compact('banners'));
    }

    public function create()
    {
        return view('admin.banner.create');
    }

    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'banner_type' => 'required|in:1,2,3,4',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'status' => 'nullable|boolean',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp'
        ], [
            'banner_type.required'=>'Please select banner type.',
            'image.required' => 'Banner image is required.',
            'image.image' => 'File must be an image.'
        ]);

        // Upload Image
        $imagePath = Helper::uploadImage($request->file('image'),'banners');

        Banner::create([
            'banner_type' => $request->banner_type,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'description' => $request->description,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'status' => $request->status ?? 1,
            'image' => $imagePath
        ]);

        return redirect()->route('banner.index')->with('success', 'Banner added successfully.');
    }

    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('admin.banner.edit',compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);
        // Validation
        $request->validate([
            'banner_type' => 'required|in:1,2,3,4',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'status' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp'
        ]);
        // Upload Image
        if ($request->hasFile('image')) {
            // Delete old image
            if ($banner->image) {
                Helper::deleteImage($banner->image);
            }
            $imagePath = Helper::uploadImage($request->file('image'),'banners');
        } else {
            $imagePath = $banner->image;

        }

        // Update Data
        $banner->update([
            'banner_type' => $request->banner_type,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'description' => $request->description,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'status' => $request->status ?? 1,
            'image' => $imagePath
        ]);

        return redirect()->route('banner.index')->with('success', 'Banner updated successfully.');
    }


    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);
        $banner->delete();
        return redirect()->route('banner.index')->with('success', 'Banner deleted successfully.');
    }


    public function toggleStatus($id)
    {
        $banner = Banner::findOrFail($id);
        $banner->status =
        $banner->status == 1 ? 0 : 1;
        $banner->save();
        return response()->json(['success' => true, 'status' => $banner->status]);
    }

}
