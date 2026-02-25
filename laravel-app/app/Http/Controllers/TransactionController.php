<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(Request $request, $walletId)
    {
        $wallet = Wallet::findOrFail($walletId);

        $data = $request->validate([
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:1000',
        ]);

        $data['wallet_id'] = $wallet->id;

        $transaction = Transaction::create($data);

        return response()->json($transaction, 201);
    }
}
