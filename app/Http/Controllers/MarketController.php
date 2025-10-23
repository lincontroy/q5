<?php
namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $transactions = $user->transactions()
            ->latest()
            ->paginate(20);

        return Inertia::render('Transactions/Index', [
            'transactions' => $transactions,
            'hasMore' => $transactions->hasMorePages(),
        ]);
    }
}