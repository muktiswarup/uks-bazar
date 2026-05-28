<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryPartnerPayout;
use Illuminate\Http\Request;

class DeliveryPayoutController extends Controller
{
    /**
     * Show the single payout configuration form.
     */
    public function index($type)
    {
        $payout = DeliveryPartnerPayout::where('category', $type)->first();
        return view('admin.delivery_payouts.index', compact('payout', 'type'));
    }

    /**
     * Update or create the single payout configuration.
     */
    public function update(Request $request, $type)
    {
        $request->validate([
            'base_distance_km' => 'required|numeric|min:0',
            'base_payout' => 'required|numeric|min:0',
            'per_km_extra' => 'required|numeric|min:0',
        ]);

        $payout = DeliveryPartnerPayout::where('category', $type)->first() ?? new DeliveryPartnerPayout();
        $payout->fill($request->all());
        $payout->category = $type;
        $payout->save();

        return redirect()->back()->with('success', strtoupper($type) . ' delivery payout configuration updated successfully.');
    }
}
