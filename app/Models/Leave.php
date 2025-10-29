<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Leave extends Model
{
    use HasFactory;

    // Leave Type Constants
    const TYPE_CASUAL = 'casual';
    const TYPE_EARNED = 'earned';
    const TYPE_SICK = 'sick';
    const TYPE_FREE_HALF_DAY = 'free_half_day';
    const TYPE_MATERNITY = 'maternity';
    const TYPE_PATERNITY = 'paternity';
    const TYPE_UNPAID = 'unpaid';

    // Day Type Constants
    const DAY_FULL = 'full_day';
    const DAY_HALF = 'half_day';

    // Status Constants
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'leave_type',
        'day_type',
        'start_date',
        'end_date',
        'total_days',
        'reason',
        'status',
        'approved_by',
        'admin_comments',
        'approved_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'approved_at' => 'datetime',
            'total_days' => 'decimal:1',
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
     * Approver relationship
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get leave type display name
     */
    public function getLeaveTypeLabel()
    {
        return match($this->leave_type) {
            self::TYPE_CASUAL => 'Casual Leave',
            self::TYPE_EARNED => 'Earned Leave',
            self::TYPE_SICK => 'Sick Leave',
            self::TYPE_FREE_HALF_DAY => 'Free Half-Day',
            self::TYPE_MATERNITY => 'Maternity Leave',
            self::TYPE_PATERNITY => 'Paternity Leave',
            self::TYPE_UNPAID => 'Unpaid Leave',
            default => ucfirst($this->leave_type),
        };
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClass()
    {
        return match($this->status) {
            self::STATUS_PENDING => 'warning',
            self::STATUS_APPROVED => 'success',
            self::STATUS_REJECTED => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Get all available leave types
     */
    public static function getLeaveTypes()
    {
        return [
            self::TYPE_CASUAL => 'Casual Leave (12 days/year)',
            self::TYPE_EARNED => 'Earned Leave (12 days/year, carries forward)',
            self::TYPE_SICK => 'Sick Leave (7 days/year)',
            self::TYPE_FREE_HALF_DAY => 'Free Half-Day (0.5/month, does not carry forward)',
            self::TYPE_MATERNITY => 'Maternity Leave',
            self::TYPE_PATERNITY => 'Paternity Leave',
            self::TYPE_UNPAID => 'Unpaid Leave',
        ];
    }
}
