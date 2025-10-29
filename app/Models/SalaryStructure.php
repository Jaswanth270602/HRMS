<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalaryStructure extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'basic_salary',
        'hra',
        'conveyance',
        'medical_allowance',
        'lta',
        'other_allowances',
        'provident_fund',
        'professional_tax',
        'employer_pf',
        'performance_bonus',
        'ctc',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array
     */
    protected function casts(): array
    {
        return [
            'basic_salary' => 'decimal:2',
            'hra' => 'decimal:2',
            'conveyance' => 'decimal:2',
            'medical_allowance' => 'decimal:2',
            'lta' => 'decimal:2',
            'other_allowances' => 'decimal:2',
            'provident_fund' => 'decimal:2',
            'professional_tax' => 'decimal:2',
            'employer_pf' => 'decimal:2',
            'performance_bonus' => 'decimal:2',
            'ctc' => 'decimal:2',
            'is_active' => 'boolean',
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
     * Calculate monthly gross salary
     */
    public function getMonthlyGrossSalary()
    {
        return $this->basic_salary + $this->hra + $this->conveyance + 
               $this->medical_allowance + $this->lta + $this->other_allowances;
    }

    /**
     * Calculate monthly deductions
     */
    public function getMonthlyDeductions()
    {
        return $this->provident_fund + $this->professional_tax;
    }

    /**
     * Calculate monthly net salary
     */
    public function getMonthlyNetSalary()
    {
        return $this->getMonthlyGrossSalary() - $this->getMonthlyDeductions();
    }
}
