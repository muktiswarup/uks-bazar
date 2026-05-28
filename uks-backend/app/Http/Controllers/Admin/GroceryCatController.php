<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\GroceryCat;
use Illuminate\Http\Request;

class GroceryCatController extends Controller
{
    public function index()
    {
        $cats = GroceryCat::withCount('subcategories')->get();
        return view('admin.grocery_cats.index', compact('cats'));
    }

    public function create()
    {
        return view('admin.grocery_cats.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'category' => 'required|string|max:255|unique:grocery_cats,category',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'img' => 'nullable|image|mimes:jpg,jpeg,png,webp'
        ], [
            'category.required' => 'Category name is required.',
            'category.unique' => 'This category already exists.',
            'img.image' => 'Thumbnail must be an image.',
        ]);

        // Image Upload using Helper
        $imagePath = Helper::uploadImage($request->file('img'), 'categories');

        // Save Data
        GroceryCat::create([
            'category'         => $request->category,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'img'              => $imagePath
        ]);

        return redirect()->route('grocery_cats.index')->with('success', 'Category added successfully.');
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
        $cat = GroceryCat::findOrFail($id);
        return view('admin.grocery_cats.edit', compact('cat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $cat = GroceryCat::findOrFail($id);
        // Validation
        $request->validate([
            'category' => 'required|string|max:255|unique:grocery_cats,category,' . $id,
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'img' => 'nullable|image|mimes:jpg,jpeg,png,webp'
        ]);

        // Image Upload (if new image)
        if ($request->hasFile('img')) {
            // delete old image
            if ($cat->img) {
                Helper::deleteImage($cat->img);
            }
            $imagePath = Helper::uploadImage($request->file('img'), 'categories');
        } else {
            $imagePath = $cat->img;
        }

        // Update Data
        $cat->update([
            'category'         => $request->category,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'img'              => $imagePath
        ]);

        return redirect()->route('grocery_cats.index')->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $category = GroceryCat::findOrFail($id);
        Helper::deleteImage($category->img);
        $category->delete();

        return redirect()->route('grocery_cats.index')->with('success', 'Category deleted successfully.');
    }
}
