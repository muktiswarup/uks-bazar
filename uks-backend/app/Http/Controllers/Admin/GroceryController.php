<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grocery;
use Illuminate\Http\Request;

class GroceryController extends Controller
{
    public function index()
    {
        $groceries = Grocery::with('variants')->get();
        // dd($groceries);
        return view('admin.grocery.index', compact('groceries'));
    }

    public function show($id)
    {
        $grocery = Grocery::with('variants.images')->findOrFail($id);
        return view('admin.grocery.show', compact('grocery'));
    }

    public function ratings($id)
    {
        $grocery = Grocery::with(['ratings.customer'])->findOrFail($id);

        return view('admin.grocery.ratings', compact('grocery'));
    }

    public function updateDelivery(Request $request, $id)
    {
        $request->validate([
            'delivery_charge' => 'required|numeric'
        ]);
        $grocery = Grocery::findOrFail($id);
        $grocery->delivery_charge = $request->delivery_charge;
        $grocery->save();
        return redirect()->back()->with('success', 'Delivery updated');
    }

    public function updateProfit(Request $request, $id)
    {
        $request->validate([
            'admin_profit_percent' => 'required|numeric'
        ]);
        $grocery = Grocery::findOrFail($id);
        $grocery->admin_profit_percent = $request->admin_profit_percent;
        $grocery->save();
        return redirect()->back()->with('success', 'Profit updated');
    }
}
