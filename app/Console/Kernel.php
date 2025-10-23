<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\RewardCode;
use Carbon\Carbon;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        // Generate reward codes daily at 12:55 for 13:00 window
        $schedule->call(function () {
            $this->generateRewardCode(13, 0, 13, 30);
        })->dailyAt('12:55');

        // Generate reward codes daily at 15:55 for 16:00 window
        $schedule->call(function () {
            $this->generateRewardCode(16, 0, 16, 30);
        })->dailyAt('15:55');

        // Deactivate expired codes every hour
        $schedule->call(function () {
            RewardCode::where('valid_until', '<', now())
                ->where('is_active', true)
                ->update(['is_active' => false]);
        })->hourly();
    }

    protected function generateRewardCode($startHour, $startMinute, $endHour, $endMinute)
    {
        $today = now();
        
        $validFrom = $today->copy()->setTime($startHour, $startMinute, 0);
        $validUntil = $today->copy()->setTime($endHour, $endMinute, 0);

        // Check if code already exists for this time window
        $existingCode = RewardCode::where('valid_from', $validFrom)
            ->where('valid_until', $validUntil)
            ->first();

        if (!$existingCode) {
            RewardCode::create([
                'code' => strtoupper(substr(md5(uniqid()), 0, 8)),
                'valid_from' => $validFrom,
                'valid_until' => $validUntil,
                'is_active' => true,
            ]);
        }
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
    }
}