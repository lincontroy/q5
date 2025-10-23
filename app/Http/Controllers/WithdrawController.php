<?php
namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithdrawController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        return Inertia::render('Withdraw/Index', [
            'balance' => $user->balance,
            'withdrawalHistory' => $user->transactions()
                ->where('type', 'withdrawal')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:20',
            'wallet_address' => 'required|string',
        ]);

        $user = Auth::user();

        if ($user->balance < $request->amount) {
            return back()->withErrors(['amount' => 'Insufficient balance']);
        }

        $transaction = $user->transactions()->create([
            'type' => 'withdrawal',
            'amount' => -$request->amount,
            'status' => 'pending',
            'reference' => 'WD-' . time() . rand(100, 999),
            'metadata' => [
                'wallet_address' => $request->wallet_address,
                'fee' => $request->fee,
                'net_amount' => $request->net_amount,
            ],
        ]);

        return redirect()->back()->with('success', 'Withdrawal request submitted successfully!');
    }
}