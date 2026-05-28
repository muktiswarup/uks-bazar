<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryFeeSlab;
use Illuminate\Http\Request;

class DeliveryFeeSlabController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($type)
    {
        $slabs = DeliveryFeeSlab::where('category', $type)->latest()->get();
        return view('admin.delivery_fee_slabs.index', compact('slabs', 'type'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $type)
    {
        $request->validate([
            'min_distance_km' => 'required|numeric|min:0',
            'max_distance_km' => 'required|numeric|gt:min_distance_km',
            'fee_amount' => 'required|numeric|min:0',
        ]);

        $data = $request->all();
        $data['category'] = $type;
        DeliveryFeeSlab::create($data);

        return redirect()->back()->with('success', 'Fee slab created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'min_distance_km' => 'required|numeric|min:0',
            'max_distance_km' => 'required|numeric|gt:min_distance_km',
            'fee_amount' => 'required|numeric|min:0',
        ]);

        $slab = DeliveryFeeSlab::findOrFail($id);
        $slab->update($request->all());

        return redirect()->back()->with('success', 'Fee slab updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $slab = DeliveryFeeSlab::findOrFail($id);
        $slab->delete();

        return redirect()->back()->with('success', 'Fee slab deleted successfully.');
    }

    /**
     * Change status of the slab.
     */
    public function changeStatus($id)
    {
        $slab = DeliveryFeeSlab::findOrFail($id);
        $slab->status = $slab->status == 1 ? 0 : 1;
        $slab->save();

        return redirect()->back()->with('success', 'Status updated successfully.');
    }
}
