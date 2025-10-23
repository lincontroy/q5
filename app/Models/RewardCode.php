<?php
// app/Models/RewardCode.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class RewardCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'valid_from',
        'valid_until',
        'is_active',
    ];

    protected $casts = [
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function claims()
    {
        return $this->hasMany(RewardClaim::class);
    }

    public function isValid()
    {
        return $this->is_active && Carbon::now()->between($this->valid_from, $this->valid_until);
    }

    public function isExpired()
    {
        return Carbon::now()->gt($this->valid_until);
    }

    public function getStatusAttribute()
    {
        if (!$this->is_active) {
            return 'inactive';
        }

        if (Carbon::now()->lt($this->valid_from)) {
            return 'upcoming';
        }

        if (Carbon::now()->gt($this->valid_until)) {
            return 'expired';
        }

        return 'active';
    }
}