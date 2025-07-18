<?php

namespace App\Http\Controllers\Rider\TransactionAPI;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
 namespace App\Http\Controllers\Rider\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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
}

