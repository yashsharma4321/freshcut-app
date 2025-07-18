<?php

namespace App\Http\Controllers\Rider\TransactionAPI;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RiderWalletTransaction;
class RiderWalletTransactioncontroller extends Controller
{
    //


    public function addWalletTransaction(Request $request)
{
    $rider = auth()->user(); // assumes rider is authenticated

    $validated = $request->validate([
        'amount'        => 'required|numeric',
        'action_type'   => 'required|in:credit,debit',
        'payment_mode'  => 'nullable|string|max:50',
        'status'        => 'nullable|in:pending,success,failed',
        'description'   => 'nullable|string|max:255',
    ]);

    $wallet = RiderWallet::firstOrCreate(['rider_id' => $rider->id]);

    if ($validated['action_type'] === 'debit' && $wallet->balance < $validated['amount']) {
        return response()->json(['message' => 'Insufficient balance'], 400);
    }

    // Update balance
    $wallet->balance += $validated['action_type'] === 'credit' ? $validated['amount'] : -$validated['amount'];
    $wallet->save();

    // Create transaction
    $transaction = RiderWalletTransaction::create([
        'rider_id'      => $rider->id,
        'amount'        => $validated['amount'],
        'action_type'   => $validated['action_type'],
        'payment_mode'  => $validated['payment_mode'] ?? 'wallet',
        'status'        => $validated['status'] ?? 'success',
        'description'   => $validated['description'],
        'transacted_at' => now(),
    ]);

    return response()->json([
        'message' => 'Wallet updated and transaction recorded.',
        'wallet_balance' => $wallet->balance,
        'transaction' => $transaction
    ]);
}


public function getWalletSummary()
{
    $rider = auth()->user();

    $wallet = $rider->wallet;
    $lastCredit = $rider->walletTransactions()->where('action_type', 'credit')->latest()->first();
    $lastDebit  = $rider->walletTransactions()->where('action_type', 'debit')->latest()->first();

    return response()->json([
        'balance' => $wallet->balance ?? 0,
        'last_credit' => $lastCredit,
        'last_debit'  => $lastDebit,
    ]);
}

}
