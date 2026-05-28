<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VendorWalletTransaction;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorPayoutController extends Controller
{
    /**
     * List all vendor payout requests
     */
    public function index(Request $request)
    {
        $query = VendorWalletTransaction::with('vendor')
            ->where('category', 'withdrawal');

        if ($request->status) {
            $query->where('status', $request->status);
        } else {
            // Default sorting for pending requests
            $query->orderByRaw("CASE WHEN status = 'pending' THEN 1 WHEN status = 'approved' THEN 2 ELSE 3 END");
        }

        $payouts = $query->latest()->paginate(20);

        return view('admin.vendor_payouts.index', compact('payouts'));
    }

    /**
     * Mark a vendor payout as paid/rejected
     */
    public function process(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:paid,rejected',
            'reference_no' => 'required_if:status,paid',
            'description' => 'nullable|string'
        ]);

        $transaction = VendorWalletTransaction::findOrFail($id);
        
        if ($transaction->status === 'paid') {
            return back()->with('error', 'This withdrawal has already been processed.');
        }

        DB::beginTransaction();
        try {
            if ($request->status === 'rejected') {
                // Refund the vendor's wallet if rejected
                $vendor = Vendor::find($transaction->vendor_id);
                if ($vendor) {
                    $vendor->increment('wallet_balance', $transaction->amount);
                }
                
                $transaction->update([
                    'status' => 'rejected',
                    'description' => $request->description ?? 'Rejected by Admin'
                ]);
            } else {
                // Mark as paid
                $transaction->update([
                    'status' => 'paid',
                    'reference_no' => $request->reference_no,
                    'description' => $request->description ?? 'Paid by Admin'
                ]);
            }

            DB::commit();
            return back()->with('success', 'Vendor payout request updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
