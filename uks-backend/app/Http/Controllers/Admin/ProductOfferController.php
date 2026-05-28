<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grocery;
use App\Models\GroceryCat;
use App\Models\GroceryVariant;
use App\Models\ProductOffer;
use Illuminate\Http\Request;

class ProductOfferController extends Controller
{
    public function index()
    {
        $offers = ProductOffer::with(['category', 'freeProduct', 'freeVariant'])->get();
        return view('admin.product_offers.index', compact('offers'));
    }

    public function create()
    {
        $categories = GroceryCat::all();
        return view('admin.product_offers.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'grocery_cat_id' => 'required|exists:grocery_cats,id',
            'min_amount' => 'required|numeric|min:0',
            'free_grocery_id' => 'required|exists:groceries,id',
            'free_variant_id' => 'required|exists:grocery_variants,id',
            'free_quantity' => 'required|integer|min:1',
            'status' => 'required|boolean'
        ]);

        ProductOffer::create($request->all());

        return redirect()->route('product-offers.index')->with('success', 'Offer created successfully.');
    }

    public function edit($id)
    {
        $offer = ProductOffer::findOrFail($id);
        $categories = GroceryCat::all();
        $products = Grocery::where('category_id', $offer->grocery_cat_id)->get();
        $variants = GroceryVariant::where('grocery_id', $offer->free_grocery_id)->get();
        
        return view('admin.product_offers.edit', compact('offer', 'categories', 'products', 'variants'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'grocery_cat_id' => 'required|exists:grocery_cats,id',
            'min_amount' => 'required|numeric|min:0',
            'free_grocery_id' => 'required|exists:groceries,id',
            'free_variant_id' => 'required|exists:grocery_variants,id',
            'free_quantity' => 'required|integer|min:1',
            'status' => 'required|boolean'
        ]);

        $offer = ProductOffer::findOrFail($id);
        $offer->update($request->all());

        return redirect()->route('product-offers.index')->with('success', 'Offer updated successfully.');
    }

    public function destroy($id)
    {
        $offer = ProductOffer::findOrFail($id);
        $offer->delete();

        return redirect()->route('product-offers.index')->with('success', 'Offer deleted successfully.');
    }

    // AJAX helper methods
    public function getProductsByCategory($categoryId)
    {
        $products = Grocery::where('category_id', $categoryId)->get();
        return response()->json($products);
    }

    public function getVariantsByProduct($productId)
    {
        $variants = GroceryVariant::where('grocery_id', $productId)->get();
        return response()->json($variants);
    }
}
