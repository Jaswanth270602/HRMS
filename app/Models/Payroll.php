<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payroll extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'salary_structure_id',
        'month',
        'year',
        'working_days',
        'present_days',
        'basic_salary',
        'hra',
        'conveyance',
        'medical_allowance',
        'lta',
        'other_allowances',
        'performance_bonus',
        'gross_salary',
        'provident_fund',
        'professional_tax',
        'tds',
        'esi',
        'deductions',
        'employer_pf',
        'net_salary',
        'generated_date',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array
     */
    protected function casts(): array
    {
        return [
            'gross_salary' => 'decimal:2',
            'deductions' => 'decimal:2',
            'net_salary' => 'decimal:2',
            'generated_date' => 'date',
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
     * Salary structure relationship
     */
    public function salaryStructure()
    {
        return $this->belongsTo(SalaryStructure::class);
    }
}
