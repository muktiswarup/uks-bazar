<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{

    public function index()
    {
        $pages = Page::latest()->get();
        return view('admin.pages.index', compact('pages'));
    }


    public function create()
    {
        return view('admin.pages.create');
    }


    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'page_name' => 'required|string|max:255|unique:pages,page_name',
            'page_description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp'
        ], [
            'page_name.required' => 'Page name is required.',
            'page_name.unique' => 'This page already exists.',
            'image.image' => 'Image must be an image.',
        ]);

        // Generate Slug
        $slug = Str::slug($request->page_name);
        // Image Upload using Helper
        $imagePath = Helper::uploadImage($request->file('image'), 'pages');
        // Save Data
        Page::create([
            'page_name'         => $request->page_name,
            'slug'              => $slug,
            'page_description'  => $request->page_description,
            'meta_title'        => $request->meta_title,
            'meta_description'  => $request->meta_description,
            'meta_keywords'     => $request->meta_keywords,
            'image'             => $imagePath,
            'status'            => 1
        ]);

        return redirect()->route('pages.index')->with('success', 'Page added successfully.');
    }


    /**
     * Display the specified resource.
     */

    public function show(string $id)
    {
        $page = Page::findOrFail($id);
        return view('admin.pages.show', compact('page'));
    }


    /**
     * Show the form for editing the specified resource.
     */

    public function edit($id)
    {
        $page = Page::findOrFail($id);
        return view('admin.pages.edit', compact('page'));
    }


    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, $id)
    {
        $page = Page::findOrFail($id);
        // Validation
        $request->validate([
            'page_name' => 'required|string|max:255|unique:pages,page_name,' . $id,
            'page_description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp'
        ]);
        // Generate Slug
        $slug = Str::slug($request->page_name);
        // Image Upload (if new image)
        if ($request->hasFile('image')) {
            // Delete old image
            if ($page->image) {
                Helper::deleteImage($page->image);
            }
            $imagePath = Helper::uploadImage($request->file('image'), 'pages');
        } else {
            $imagePath = $page->image;
        }


        // Update Data
        $page->update([
            'page_name'         => $request->page_name,
            'slug'              => $slug,
            'page_description'  => $request->page_description,
            'meta_title'        => $request->meta_title,
            'meta_description'  => $request->meta_description,
            'meta_keywords'     => $request->meta_keywords,
            'image'             => $imagePath
        ]);

        return redirect()->route('pages.index')->with('success', 'Page updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */

    public function destroy($id)
    {
        $page = Page::findOrFail($id);
        // Delete Image
        if ($page->image) {
            Helper::deleteImage($page->image);
        }
        $page->delete();
        return redirect()->route('pages.index')->with('success', 'Page deleted successfully.');
    }
}
