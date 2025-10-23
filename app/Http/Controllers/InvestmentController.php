<?php
// app/Http/Controllers/InvestmentController.php

namespace App\Http\Controllers;

use App\Models\InvestmentPackage;
use App\Models\UserInvestment;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvestmentController extends Controller
{
    public function index()
    {
        $packages = InvestmentPackage::where('is_active', true)->get();
        $userInvestments = Auth::user()->investments()->with('package')->latest()->get();

        return Inertia::render('Investments/Index', [
            'packages' => $packages,
            'investments' => $userInvestments,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'package_id' => 'required|exists:investment_packages,id',
            'amount' => 'required|numeric|min:0',
        ]);

        $package = InvestmentPackage::findOrFail($request->package_id);
        $user = Auth::user();

        if ($user->balance < $request->amount) {
            return back()->withErrors(['amount' => 'Insufficient balance']);
        }

        if ($request->amount < $package->min_amount) {
            return back()->withErrors(['amount' => "Minimum investment for {$package->name} is {$package->min_amount}"]);
        }

        // Check if user already has active investment
        if ($user->activeInvestment) {
            return back()->withErrors(['investment' => 'You already have an active investment']);
        }

        DB::transaction(function () use ($user, $package, $request) {
            // Deduct amount from balance
            $user->decrement('balance', $request->amount);

            // Create investment
            $investment = UserInvestment::create([
                'user_id' => $user->id,
                'package_id' => $package->id,
                'amount' => $request->amount,
                'status' => 'active',
                'start_date' => now(),
            ]);

            // Create transaction record
            $user->transactions()->create([
                'type' => 'investment',
                'amount' => -$request->amount,
                'status' => 'completed',
                'reference' => 'INV-' . time(),
            ]);

            // Process referral bonus if applicable
            if ($user->referred_by) {
                $referrer = $user->referrer;
                $referralBonus = $package->referral_reward;

                $referrer->increment('balance', $referralBonus);
                $referrer->transactions()->create([
                    'type' => 'referral',
                    'amount' => $referralBonus,
                    'status' => 'completed',
                    'reference' => 'REF-' . time(),
                    'metadata' => ['referred_user' => $user->id],
                ]);
            }
        });

        return redirect()->route('dashboard')->with('success', 'Investment created successfully!');
    }
}