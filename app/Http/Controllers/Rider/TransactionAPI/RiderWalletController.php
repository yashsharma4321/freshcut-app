<?php

namespace App\Http\Controllers\Rider\TransactionAPI;
//  namespace App\Http\Controllers\Rider\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RiderWalletTransaction;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
use App\Models\RiderWallet;
use Illuminate\Support\Facades\Auth;

class RiderWalletController extends Controller
{
    //
   
    public function getWallet()
    {
        $rider = Auth::user(); // Rider must be authenticated

        if (!$rider) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $wallet = RiderWallet::firstOrCreate(
            ['rider_id' => $rider->id],
            ['balance' => 0.00]
        );

        return response()->json([
            'balance' => $wallet->balance,
            'last_updated' => $wallet->updated_at->format('d M Y, h:i A')
        ]);
    }

    public function updateWallet(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'action' => 'required|in:credit,debit',
        ]);

        $rider = Auth::user();
        if (!$rider) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $wallet = RiderWallet::firstOrCreate(['rider_id' => $rider->id]);

        if ($request->action === 'debit') {
            if ($wallet->balance < $request->amount) {
                return response()->json(['message' => 'Insufficient balance'], 400);
            }
            $wallet->balance -= $request->amount;
        } else {
            $wallet->balance += $request->amount;
        }

        $wallet->save();

        return response()->json([
            'message' => 'Wallet updated successfully',
            'new_balance' => $wallet->balance
        ]);
    }
    public function addwallet(Request $request)
{
    // ✅ Validate input
    $request->validate([
        'amount' => 'required|numeric|min:1',
        'action' => 'required|in:credit,debit',
    ]);

    // ✅ Get authenticated rider
    $rider = Auth::user();
    if (!$rider) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    // ✅ Get or create wallet
    $wallet = RiderWallet::firstOrCreate(
        ['rider_id' => $rider->id],
        ['balance' => 0]
    );

    $amount = $request->amount;

    // ✅ Handle debit/credit
    if ($request->action === 'debit') {
        if ($wallet->balance < $amount) {
            return response()->json([
                'message' => 'Insufficient balance',
                'current_balance' => $wallet->balance
            ], 400);
        }
        $wallet->balance -= $amount;
        $wallet->last_debited_amount = $amount;
    } else {
        $wallet->balance += $amount;
        $wallet->last_credited_amount = $amount;
    }

    $wallet->last_updated_at = now();
    $wallet->save();

    // ✅ Store transaction record
    RiderWalletTransaction::create([
        'rider_id'      => $rider->id,
        'amount'        => $amount,
        'action_type'   => $request->action,
        'payment_mode'  => $request->payment_mode ?? 'manual', // optional
        'status'        => 'success',
        'description'   => $request->description ?? ucfirst($request->action) . ' via app',
        'transacted_at' => now(),
    ]);

    return response()->json([
        'message' => 'Wallet ' . ($request->action === 'credit' ? 'credited' : 'debited') . ' successfully',
        'new_balance' => $wallet->balance
    ]);
}

}

