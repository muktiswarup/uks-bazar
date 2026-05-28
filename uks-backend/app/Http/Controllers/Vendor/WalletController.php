<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorWalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    /**
     * Show wallet balance and transaction history
     */
    public function index()
    {
        $vendor = Auth::guard('vendor')->user();
        
        $transactions = VendorWalletTransaction::where('vendor_id', $vendor->id)
            ->latest()
            ->paginate(15);

        // Calculate summaries
        $totalEarned = VendorWalletTransaction::where('vendor_id', $vendor->id)
            ->where('type', 'credit')
            ->sum('amount');
            
        $totalWithdrawn = VendorWalletTransaction::where('vendor_id', $vendor->id)
            ->where('category', 'withdrawal')
            ->whereIn('status', ['paid', 'pending'])
            ->sum('amount');

        return view('vendor.wallet', compact('vendor', 'transactions', 'totalEarned', 'totalWithdrawn'));
    }

    /**
     * Handle payout request
     */
    public function requestPayout(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:500', // Minimum payout limit for vendors
        ]);

        $vendor = Auth::guard('vendor')->user();

        if ($vendor->wallet_balance < $request->amount) {
            return back()->with('error', 'Insufficient balance in your wallet.');
        }

        DB::beginTransaction();
        try {
            // 1. Deduct from wallet
            $vendor->decrement('wallet_balance', $request->amount);

            // 2. Create pending transaction
            VendorWalletTransaction::create([
                'vendor_id' => $vendor->id,
                'amount' => $request->amount,
                'type' => 'debit',
                'category' => 'withdrawal',
                'status' => 'pending',
                'description' => 'Payout request',
            ]);

            DB::commit();
            return back()->with('success', 'Your payout request of ₹' . number_format($request->amount, 2) . ' has been submitted.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
