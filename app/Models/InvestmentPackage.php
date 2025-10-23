<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'min_amount',
        'referral_reward',
        'description',
        'daily_return',
        'duration',
        'color',
        'icon',
        'is_active',
    ];

    protected $casts = [
        'min_amount' => 'decimal:2',
        'referral_reward' => 'decimal:2',
        'daily_return' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function investments()
    {
        return $this->hasMany(UserInvestment::class);
    }

    // Helper method to calculate estimated returns
    public function calculateReturns($amount)
    {
        $totalReturn = $amount * ($this->daily_return / 100) * $this->duration;
        return [
            'total_return' => $totalReturn,
            'estimated_total' => $amount + $totalReturn,
            'daily_earnings' => $amount * ($this->daily_return / 100),
        ];
    }
}