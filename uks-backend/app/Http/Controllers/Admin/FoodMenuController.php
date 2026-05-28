<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoodMenu;
use App\Helpers\Helper;
use Illuminate\Http\Request;

class FoodMenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $foodMenus = FoodMenu::latest()->get();
        return view('admin.food_menu.index', compact('foodMenus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->only('name');

        if ($request->hasFile('image')) {
            $data['image'] = Helper::uploadImage($request->file('image'), 'food_menu');
        }

        FoodMenu::create($data);

        return back()->with('success', 'Food menu item added successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $foodMenu = FoodMenu::findOrFail($id);
        $data = $request->only('name', 'status');

        if ($request->hasFile('image')) {
            // Delete old image
            if ($foodMenu->image) {
                Helper::deleteImage($foodMenu->image);
            }
            $data['image'] = Helper::uploadImage($request->file('image'), 'food_menu');
        }

        $foodMenu->update($data);

        return back()->with('success', 'Food menu item updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $foodMenu = FoodMenu::findOrFail($id);

        if ($foodMenu->image) {
            Helper::deleteImage($foodMenu->image);
        }

        $foodMenu->delete();

        return back()->with('success', 'Food menu item deleted successfully!');
    }
}
