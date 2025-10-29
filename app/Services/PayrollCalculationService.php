<?php

namespace App\Services;

class PayrollCalculationService
{
    /**
     * Calculate TDS (Tax Deducted at Source) based on annual salary
     * Following Indian Income Tax slabs for FY 2024-25
     */
    public function calculateTDS($annualSalary)
    {
        // Standard deduction
        $standardDeduction = 50000;
        
        // Taxable income after standard deduction
        $taxableIncome = $annualSalary - $standardDeduction;
        
        // If taxable income is less than 7 lakhs (new tax regime), no tax
        if ($taxableIncome <= 700000) {
            return 0;
        }
        
        $tax = 0;
        
        // New Tax Regime Slabs (FY 2024-25)
        if ($taxableIncome <= 300000) {
            $tax = 0;
        } elseif ($taxableIncome <= 700000) {
            $tax = 0; // Up to 7 lakhs is tax free in new regime
        } elseif ($taxableIncome <= 1000000) {
            // 5% on income between 7-10 lakhs
            $tax = ($taxableIncome - 700000) * 0.05;
        } elseif ($taxableIncome <= 1200000) {
            // 5% on 3 lakhs + 10% on income between 10-12 lakhs
            $tax = 15000 + (($taxableIncome - 1000000) * 0.10);
        } elseif ($taxableIncome <= 1500000) {
            // Previous + 15% on income between 12-15 lakhs
            $tax = 15000 + 20000 + (($taxableIncome - 1200000) * 0.15);
        } else {
            // Previous + 20% on income above 15 lakhs
            $tax = 15000 + 20000 + 45000 + (($taxableIncome - 1500000) * 0.20);
        }
        
        // Add 4% Health and Education Cess
        $tax = $tax * 1.04;
        
        // Monthly TDS
        return round($tax / 12, 2);
    }
    
    /**
     * Calculate Employee PF (Provident Fund)
     * 12% of Basic Salary (capped at 15,000 basic)
     */
    public function calculateEmployeePF($basicSalary)
    {
        $pfBasicCap = 15000;
        $applicableBasic = min($basicSalary, $pfBasicCap);
        return round($applicableBasic * 0.12, 2);
    }
    
    /**
     * Calculate Employer PF contribution
     * 12% of Basic Salary (capped at 15,000 basic)
     */
    public function calculateEmployerPF($basicSalary)
    {
        return $this->calculateEmployeePF($basicSalary);
    }
    
    /**
     * Calculate Professional Tax (varies by state, using Maharashtra as example)
     */
    public function calculateProfessionalTax($monthlySalary)
    {
        if ($monthlySalary <= 7500) {
            return 0;
        } elseif ($monthlySalary <= 10000) {
            return 175;
        } else {
            return 200; // For salaries above 10,000
        }
    }
    
    /**
     * Calculate ESI (Employee State Insurance)
     * Applicable if monthly gross salary is less than or equal to 21,000
     */
    public function calculateESI($grossSalary)
    {
        if ($grossSalary <= 21000) {
            return round($grossSalary * 0.0075, 2); // 0.75% employee contribution
        }
        return 0;
    }
    
    /**
     * Generate complete payroll breakdown
     */
    public function generatePayrollBreakdown($salaryStructure, $workingDays, $presentDays)
    {
        // Calculate pro-rata salary if not full month
        $proRataFactor = $presentDays / $workingDays;
        
        // Earnings
        $basicSalary = round($salaryStructure->basic_salary * $proRataFactor, 2);
        $hra = round($salaryStructure->hra * $proRataFactor, 2);
        $conveyance = round($salaryStructure->conveyance * $proRataFactor, 2);
        $medicalAllowance = round($salaryStructure->medical_allowance * $proRataFactor, 2);
        $lta = round($salaryStructure->lta * $proRataFactor, 2);
        $otherAllowances = round($salaryStructure->other_allowances * $proRataFactor, 2);
        $performanceBonus = round($salaryStructure->performance_bonus * $proRataFactor, 2);
        
        $grossSalary = $basicSalary + $hra + $conveyance + $medicalAllowance + $lta + $otherAllowances + $performanceBonus;
        
        // Deductions
        $employeePF = $this->calculateEmployeePF($salaryStructure->basic_salary);
        $professionalTax = $this->calculateProfessionalTax($grossSalary);
        $monthlyTDS = $this->calculateTDS($salaryStructure->ctc);
        $esi = $this->calculateESI($grossSalary);
        
        $totalDeductions = $employeePF + $professionalTax + $monthlyTDS + $esi;
        
        $netSalary = $grossSalary - $totalDeductions;
        
        return [
            'earnings' => [
                'basic_salary' => $basicSalary,
                'hra' => $hra,
                'conveyance' => $conveyance,
                'medical_allowance' => $medicalAllowance,
                'lta' => $lta,
                'other_allowances' => $otherAllowances,
                'performance_bonus' => $performanceBonus,
            ],
            'gross_salary' => $grossSalary,
            'deductions' => [
                'provident_fund' => $employeePF,
                'professional_tax' => $professionalTax,
                'tds' => $monthlyTDS,
                'esi' => $esi,
            ],
            'total_deductions' => $totalDeductions,
            'net_salary' => $netSalary,
            'employer_contributions' => [
                'employer_pf' => $this->calculateEmployerPF($salaryStructure->basic_salary),
            ],
        ];
    }
}

