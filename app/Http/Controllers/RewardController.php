<?php

namespace App\Http\Controllers;

use App\Models\RewardCode;
use App\Models\RewardClaim;
use App\Models\UserInvestment;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RewardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get current active reward code
        $currentCode = RewardCode::where('is_active', true)
            ->where('valid_from', '<=', now())
            ->where('valid_until', '>=', now())
            ->first();

        // Get user's reward claims
        $userClaims = $user->rewardClaims()
            ->with('rewardCode')
            ->latest()
            ->get();

        // Check if user has active investment
        $activeInvestment = $user->activeInvestment;

        // Check if user can claim reward today
        $canClaim = $user->canClaimReward() && $activeInvestment;

        return Inertia::render('Rewards/Index', [
            'currentCode' => $currentCode,
            'userClaims' => $userClaims,
            'activeInvestment' => $activeInvestment,
            'canClaim' => $canClaim,
            'nextSession' => $this->getNextRewardSession(),
        ]);
    }

    public function claim(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:20',
        ]);

        $user = Auth::user();

        // Check if user has active investment
        if (!$user->activeInvestment) {
            return back()->withErrors(['code' => 'You need an active investment to claim rewards.']);
        }

        // Check if user already claimed today
        if (!$user->canClaimReward()) {
            return back()->withErrors(['code' => 'You have already claimed your reward today.']);
        }

        $rewardCode = RewardCode::where('code', $request->code)
            ->where('is_active', true)
            ->first();

        if (!$rewardCode) {
            return back()->withErrors(['code' => 'Invalid reward code.']);
        }

        if (!$rewardCode->isValid()) {
            return back()->withErrors(['code' => 'This reward code has expired or is not yet active.']);
        }

        // Check if current time is within valid hours (13:00 or 16:00)
        $currentHour = now()->hour;
        if (!in_array($currentHour, [13, 16])) {
            return back()->withErrors(['code' => 'Reward codes can only be claimed at 13:00 or 16:00 server time.']);
        }

        try {
            DB::transaction(function () use ($user, $rewardCode) {
                // Calculate 1% of active investment
                $rewardAmount = $user->activeInvestment->amount * 0.01;

                // Add reward to user balance
                $user->increment('balance', $rewardAmount);

                // Create reward claim record
                RewardClaim::create([
                    'user_id' => $user->id,
                    'reward_code_id' => $rewardCode->id,
                    'amount' => $rewardAmount,
                ]);

                // Create transaction record
                $user->transactions()->create([
                    'type' => 'bonus',
                    'amount' => $rewardAmount,
                    'status' => 'completed',
                    'reference' => 'REW-' . time() . rand(100, 999),
                    'metadata' => [
                        'reward_code' => $rewardCode->code,
                        'investment_id' => $user->activeInvestment->id,
                    ],
                ]);

                // Update last claim time
                $user->update(['last_code_claim' => now()]);
            });

            return redirect()->route('rewards.index')->with('success', "Reward of " . number_format($rewardAmount, 2) . " USDT claimed successfully!");

        } catch (\Exception $e) {
            return back()->withErrors(['code' => 'Failed to claim reward. Please try again.']);
        }
    }

    private function getNextRewardSession()
    {
        $now = now();
        $sessions = [
            '13:00' => $now->copy()->setTime(13, 0, 0),
            '16:00' => $now->copy()->setTime(16, 0, 0),
        ];

        foreach ($sessions as $time => $session) {
            if ($now->lt($session)) {
                return [
                    'time' => $time,
                    'datetime' => $session,
                    'countdown' => $now->diff($session),
                ];
            }
        }

        // If both sessions passed today, return first session tomorrow
        return [
            'time' => '13:00',
            'datetime' => $now->copy()->addDay()->setTime(13, 0, 0),
            'countdown' => $now->diff($now->copy()->addDay()->setTime(13, 0, 0)),
        ];
    }
}