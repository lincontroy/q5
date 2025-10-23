<?php

namespace App\Http\Controllers;

use App\Models\InvestmentPackage;
use App\Models\Transaction;
use App\Models\UserInvestment;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Calculate portfolio statistics
        $totalBalance = $user->balance;
        $activeInvestments = $user->investments()->where('status', 'active')->get();
        
        // Calculate total invested amount
        $totalInvested = $activeInvestments->sum('amount');
        
        // Calculate today's potential rewards (1% of active investments)
        $todayRewards = $activeInvestments->sum('amount') * 0.01;
        
        // Calculate total earnings from bonuses and referrals
        $totalEarnings = $user->transactions()
            ->whereIn('type', ['bonus', 'referral'])
            ->where('status', 'completed')
            ->sum('amount');
            
        // Calculate referral earnings
        $referralEarnings = $user->transactions()
            ->where('type', 'referral')
            ->where('status', 'completed')
            ->sum('amount');
        
        // Mock 24h change for demo (in real app, calculate from actual data)
        $change24h = 5.71; // 5.71%
        $changeAmount = $totalBalance * ($change24h / 100);

        $portfolioData = [
            'totalBalance' => $totalBalance, // Include invested amount in total
            'change24h' => $change24h,
            'changeAmount' => $changeAmount,
            'activeInvestments' => $activeInvestments->count(),
            'totalProfitLoss' => $totalEarnings,
            'todayRewards' => $todayRewards,
            'referralEarnings' => $referralEarnings,
            'totalInvested' => $totalInvested,
        ];

        // Get active investments with progress calculation
        $activeInvestmentsData = $activeInvestments->map(function ($investment) {
            $startDate = Carbon::parse($investment->start_date);
            $daysCompleted = $startDate->diffInDays(Carbon::now());
            $progress = min(100, ($daysCompleted / $investment->package->duration) * 100);
            
            $earned = $investment->amount * ($investment->package->daily_return / 100) * $daysCompleted;
            $estimatedTotal = $investment->amount + ($investment->amount * ($investment->package->daily_return / 100) * $investment->package->duration);

            return [
                'id' => $investment->id,
                'planName' => $investment->package->name,
                'planIcon' => $investment->package->icon,
                'planColor' => $investment->package->color,
                'startDate' => $investment->start_date,
                'daysCompleted' => $daysCompleted,
                'totalDays' => $investment->package->duration,
                'progress' => $progress,
                'amount' => $investment->amount,
                'earned' => $earned,
                'estimatedTotal' => $estimatedTotal,
            ];
        });

        // Get recent activity
        $recentActivity = $user->transactions()
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($transaction) {
                $typeConfig = $this->getTransactionTypeConfig($transaction->type);
                
                return [
                    'id' => $transaction->id,
                    'type' => $transaction->type,
                    'icon' => $typeConfig['icon'],
                    'title' => $typeConfig['title'],
                    'timestamp' => $transaction->created_at,
                    'amount' => ($transaction->amount >= 0 ? '+' : '') . number_format($transaction->amount, 2),
                    'amountClass' => $transaction->amount >= 0 ? 'positive' : 'neutral',
                ];
            });

        // Get all investment packages
        $investmentPlans = InvestmentPackage::where('is_active', true)->get();

        return Inertia::render('Dashboard/Index', [
            'portfolioData' => $portfolioData,
            'activeInvestments' => $activeInvestmentsData,
            'recentActivity' => $recentActivity,
            'investmentPlans' => $investmentPlans,
        ]);
    }

    private function getTransactionTypeConfig($type)
    {
        $configs = [
            'deposit' => ['icon' => 'fas fa-arrow-down', 'title' => 'USDT Deposit'],
            'withdrawal' => ['icon' => 'fas fa-arrow-up', 'title' => 'Withdrawal Request'],
            'bonus' => ['icon' => 'fas fa-gift', 'title' => 'Daily Reward Received'],
            'referral' => ['icon' => 'fas fa-users', 'title' => 'Referral Bonus'],
            'investment' => ['icon' => 'fas fa-chart-line', 'title' => 'Investment Made'],
        ];

        return $configs[$type] ?? ['icon' => 'fas fa-exchange-alt', 'title' => 'Transaction'];
    }
}