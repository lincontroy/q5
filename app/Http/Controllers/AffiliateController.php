<?php
namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class AffiliateController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $user->generateReferralCode();

        $stats = [
            'total_referrals' => $user->referrals()->count(),
            'total_earnings' => $user->transactions()
                ->where('type', 'referral')
                ->where('status', 'completed')
                ->sum('amount'),
            'active_referrals' => $user->referrals()
                ->whereHas('investments')
                ->count(),
            'monthly_earnings' => $user->transactions()
                ->where('type', 'referral')
                ->where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->sum('amount'),
        ];

        $referrals = $user->referrals()
            ->withSum(['transactions as total_invested' => function($query) {
                $query->where('type', 'investment')->where('status', 'completed');
            }], 'amount')
            ->latest()
            ->get();

        return Inertia::render('Affiliate/Index', [
            'stats' => $stats,
            'referrals' => $referrals,
            'referralLink' => route('register', ['ref' => $user->referral_code]),
            'referralCode' => $user->referral_code,
        ]);
    }
}