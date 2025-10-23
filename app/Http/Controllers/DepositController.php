<?php
namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DepositController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        return Inertia::render('Deposit/Index', [
            'walletAddress' => 'TXYZ1234567890abcdefghijklmnopqrstuvw', // This would come from config
            'recentDeposits' => $user->transactions()
                ->where('type', 'deposit')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:50',
            'transaction_hash' => 'nullable|string',
            'method' => 'required|string|in:usdt,bank',
        ]);

        $user = Auth::user();

        $transaction = $user->transactions()->create([
            'type' => 'deposit',
            'amount' => $request->amount,
            'status' => 'pending',
            'reference' => 'DEP-' . time() . rand(100, 999),
            'metadata' => [
                'transaction_hash' => $request->transaction_hash,
                'method' => $request->method,
            ],
        ]);

        return redirect()->back()->with('success', 'Deposit request submitted successfully!');
    }
}