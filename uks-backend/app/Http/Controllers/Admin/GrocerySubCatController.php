<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\GroceryCat;
use App\Models\GrocerySubcat;
use Illuminate\Http\Request;

class GrocerySubCatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Subcats = GrocerySubcat::with('category')->get();
        return view('admin.grocery_subcats.index', compact('Subcats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = GroceryCat::all();

        return view('admin.grocery_subcats.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'category_id' => 'required|exists:grocery_cats,id',
            'sub_category' => 'required|string|max:255|unique:grocery_subcats,sub_category',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'img' => 'nullable|image|mimes:jpg,jpeg,png,webp'
        ], [
            'category_id.required' => 'Please select a category.',
            'sub_category.required' => 'Sub category name is required.',
            'sub_category.unique' => 'This sub category already exists.',
            'img.image' => 'Thumbnail must be an image.',
        ]);
        // Image Upload using Helper
        $imagePath = Helper::uploadImage($request->file('img'), 'subcategories');

        // Save Data
        GrocerySubcat::create([
            'category_id'      => $request->category_id,
            'sub_category'     => $request->sub_category,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'img'              => $imagePath
        ]);
        return redirect()->route('grocery-sub-category.index')->with('success', 'Sub Category added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $subcat = GrocerySubcat::findOrFail($id);
        $categories = GroceryCat::all();
        return view('admin.grocery_subcats.edit', compact('subcat', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $subcat = GrocerySubcat::findOrFail($id);
        // Validation
        $request->validate([
            'category_id' => 'required|exists:grocery_cats,id',
            'sub_category' => 'required|string|max:255|unique:grocery_subcats,sub_category,' . $id,
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'img' => 'nullable|image|mimes:jpg,jpeg,png,webp'
        ], [
            'category_id.required' => 'Please select a category.',
            'sub_category.required' => 'Sub category name is required.',
            'sub_category.unique' => 'This sub category already exists.',
            'img.image' => 'Thumbnail must be an image.',
        ]);

        // Image Upload
        if ($request->hasFile('img')) {
            // Delete old image
            if ($subcat->img) {
                Helper::deleteImage($subcat->img);
            }

            $imagePath = Helper::uploadImage($request->file('img'), 'subcategories');
        } else {
            $imagePath = $subcat->img;
        }

        // Update Data
        $subcat->update([
            'category_id'      => $request->category_id,
            'sub_category'     => $request->sub_category,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'img'              => $imagePath
        ]);

        return redirect()->route('grocery-sub-category.index')->with('success', 'Sub Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
