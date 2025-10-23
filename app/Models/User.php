<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'balance',
        'usdt_wallet',
        'referral_code',
        'referred_by',
        'last_code_claim',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'balance' => 'decimal:2',
            'last_code_claim' => 'datetime',
        ];
    }

    // Relationships
    public function investments()
    {
        return $this->hasMany(UserInvestment::class);
    }

    public function activeInvestment()
    {
        return $this->hasOne(UserInvestment::class)->where('status', 'active');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function referrals()
    {
        return $this->hasMany(User::class, 'referred_by');
    }

   

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    // Methods
    public function generateReferralCode()
    {
        if (!$this->referral_code) {
            $this->referral_code = strtoupper(substr(md5(uniqid()), 0, 8));
            $this->save();
        }
        return $this->referral_code;
    }

  
    public function rewardClaims()
{
    return $this->hasMany(RewardClaim::class);
}

public function canClaimReward()
{
    if (!$this->last_code_claim) {
        return true;
    }

    return !$this->last_code_claim->isToday();
}

public function getTodayRewardsAttribute()
{
    return $this->rewardClaims()
        ->whereDate('created_at', today())
        ->sum('amount');
}

public function getTotalRewardsAttribute()
{
    return $this->rewardClaims()->sum('amount');
}
}