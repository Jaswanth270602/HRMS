<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LeaveBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'year',
        'casual_total',
        'earned_total',
        'sick_total',
        'casual_used',
        'earned_used',
        'sick_used',
        'earned_carried_forward',
        'half_day_months_used',
        'free_half_day_months_used',
    ];

    protected function casts(): array
    {
        return [
            'half_day_months_used' => 'array',
            'free_half_day_months_used' => 'array',
            'casual_total' => 'decimal:1',
            'earned_total' => 'decimal:1',
            'sick_total' => 'decimal:1',
            'casual_used' => 'decimal:1',
            'earned_used' => 'decimal:1',
            'sick_used' => 'decimal:1',
            'earned_carried_forward' => 'decimal:1',
        ];
    }

    /**
     * User relationship
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get remaining balance for a specific leave type
     */
    public function getRemaining($leaveType)
    {
        $totalField = $leaveType . '_total';
        $usedField = $leaveType . '_used';
        
        $total = $this->$totalField ?? 0;
        $used = $this->$usedField ?? 0;
        
        // Add carried forward for earned leaves
        if ($leaveType === 'earned') {
            $total += $this->earned_carried_forward;
        }
        
        return $total - $used;
    }

    /**
     * Check if half-day leave is available for a given month
     */
    public function canTakeHalfDayInMonth($month)
    {
        $usedMonths = $this->half_day_months_used ?? [];
        return !in_array($month, $usedMonths);
    }

    /**
     * Mark half-day leave as used for a month
     */
    public function markHalfDayUsed($month)
    {
        $usedMonths = $this->half_day_months_used ?? [];
        if (!in_array($month, $usedMonths)) {
            $usedMonths[] = $month;
            $this->half_day_months_used = $usedMonths;
            $this->save();
        }
    }

    /**
     * Check if free half-day leave is available for a given month
     */
    public function canTakeFreeHalfDayInMonth($month)
    {
        $usedMonths = $this->free_half_day_months_used ?? [];
        return !in_array($month, $usedMonths);
    }

    /**
     * Mark free half-day leave as used for a month
     */
    public function markFreeHalfDayUsed($month)
    {
        $usedMonths = $this->free_half_day_months_used ?? [];
        if (!in_array($month, $usedMonths)) {
            $usedMonths[] = $month;
            $this->free_half_day_months_used = $usedMonths;
            $this->save();
        }
    }
}
