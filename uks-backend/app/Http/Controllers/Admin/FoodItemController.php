<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoodItem;
use App\Models\FoodMenu;
use App\Helpers\Helper;
use Illuminate\Http\Request;

class FoodItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $foodItems = FoodItem::with('menu')->latest()->get();
        $foodMenus = FoodMenu::where('status', 1)->get();
        return view('admin.food_item.index', compact('foodItems', 'foodMenus'));
    }

    /**
     * Update the delivery charge for a specific food item.
     */
    public function updateDelivery(Request $request, $id)
    {
        $request->validate([
            'delivery_charge' => 'required|numeric|min:0',
        ]);

        try {
            $foodItem = FoodItem::findOrFail($id);
            $foodItem->update([
                'delivery_charge' => $request->delivery_charge
            ]);

            return redirect()->back()->with('success', 'Delivery charge updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function ratings($id)
    {
        $foodItem = FoodItem::with(['variants.images'])->findOrFail($id);
        // Assuming there's a related ratings table/model for food items similar to groceries
        // For now, let's just use what's available or leave a placeholder if the ratings model isn't known yet.
        // Looking at GroceryController: $grocery = Grocery::with(['ratings.customer'])->findOrFail($id);
        return view('admin.food_item.ratings', compact('foodItem'));
    }

    public function updateProfit(Request $request, $id)
    {
        $request->validate([
            'admin_profit_percent' => 'required|numeric'
        ]);
        $foodItem = FoodItem::findOrFail($id);
        $foodItem->admin_profit_percent = $request->admin_profit_percent;
        $foodItem->save();
        return redirect()->back()->with('success', 'Profit updated');
    }
}
