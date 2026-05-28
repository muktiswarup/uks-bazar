<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\DriverWalletTransaction;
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
        $driver = Auth::guard('driver')->user();
        
        $transactions = DriverWalletTransaction::where('driver_id', $driver->id)
            ->latest()
            ->paginate(15);

        // Calculate some summaries
        $totalEarned = DriverWalletTransaction::where('driver_id', $driver->id)
            ->where('type', 'credit')
            ->where('category', 'earning')
            ->sum('amount');
            
        $totalWithdrawn = DriverWalletTransaction::where('driver_id', $driver->id)
            ->where('type', 'debit')
            ->where('category', 'withdrawal')
            ->where('status', 'paid')
            ->sum('amount');

        return view('driver.wallet', compact('driver', 'transactions', 'totalEarned', 'totalWithdrawn'));
    }

    /**
     * Handle payout/claim request
     */
    public function requestPayout(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100', // Minimum payout limit
        ]);

        $driver = Auth::guard('driver')->user();

        if ($driver->wallet_balance < $request->amount) {
            return back()->with('error', 'Insufficient balance in your wallet.');
        }

        DB::beginTransaction();
        try {
            // 1. Deduct from wallet immediately to prevent double spend
            $driver->decrement('wallet_balance', $request->amount);

            // 2. Create pending debit transaction
            DriverWalletTransaction::create([
                'driver_id' => $driver->id,
                'amount' => $request->amount,
                'type' => 'debit',
                'category' => 'withdrawal',
                'status' => 'pending',
                'description' => 'Payout request',
            ]);

            DB::commit();
            return back()->with('success', 'Your payout request of ₹' . number_format($request->amount, 2) . ' has been submitted and is pending verification.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
