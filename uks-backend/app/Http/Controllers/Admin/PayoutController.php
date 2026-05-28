<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DriverWalletTransaction;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayoutController extends Controller
{
    /**
     * List all payout requests
     */
    public function index(Request $request)
    {
        $query = DriverWalletTransaction::with('driver')
            ->where('category', 'withdrawal');

        if ($request->status) {
            $query->where('status', $request->status);
        } else {
            // Default to showing pending/approved first
            $query->orderByRaw("CASE WHEN status = 'pending' THEN 1 WHEN status = 'approved' THEN 2 ELSE 3 END");
        }

        $payouts = $query->latest()->paginate(20);

        return view('admin.payouts.index', compact('payouts'));
    }

    /**
     * Mark a payout as paid/completed
     */
    public function process(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:paid,rejected',
            'reference_no' => 'required_if:status,paid',
            'description' => 'nullable|string'
        ]);

        $transaction = DriverWalletTransaction::findOrFail($id);
        
        if ($transaction->status === 'paid') {
            return back()->with('error', 'This withdrawal has already been processed.');
        }

        DB::beginTransaction();
        try {
            if ($request->status === 'rejected') {
                // Refund the driver's wallet if rejected
                $driver = Driver::find($transaction->driver_id);
                $driver->increment('wallet_balance', $transaction->amount);
                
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
            return back()->with('success', 'Payout request updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
