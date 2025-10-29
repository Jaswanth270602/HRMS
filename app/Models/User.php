<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'mobile',
        'personal_email',
        'designation',
        'city',
        'date_of_birth',
        'profile_picture',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is employee
     */
    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    /**
     * Employee relationship
     */
    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    /**
     * Attendances relationship
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Leaves relationship
     */
    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }

    /**
     * Leave balances relationship
     */
    public function leaveBalances()
    {
        return $this->hasMany(LeaveBalance::class);
    }

    /**
     * Get current year leave balance
     */
    public function currentLeaveBalance()
    {
        return $this->hasOne(LeaveBalance::class)->where('year', date('Y'));
    }

    /**
     * Salary structure relationship
     */
    public function salaryStructure()
    {
        return $this->hasOne(SalaryStructure::class);
    }

    /**
     * Payrolls relationship
     */
    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    /**
     * Documents relationship
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
