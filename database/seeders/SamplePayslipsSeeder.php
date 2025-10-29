<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Payroll;
use App\Models\SalaryStructure;
use App\Services\PayrollCalculationService;
use Carbon\Carbon;

class SamplePayslipsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payrollService = new PayrollCalculationService();
        $currentDate = Carbon::now();
        
        // Get all users with salary structures
        $users = User::has('salaryStructure')->get();
        
        // Generate payslips for last 3 months
        for ($i = 1; $i <= 3; $i++) {
            $date = $currentDate->copy()->subMonths($i);
            $month = $date->month;
            $year = $date->year;
            $daysInMonth = $date->daysInMonth;
            
            foreach ($users as $user) {
                $salaryStructure = $user->salaryStructure;
                
                if (!$salaryStructure) {
                    continue;
                }
                
                // Check if payslip already exists
                $exists = Payroll::where('user_id', $user->id)
                    ->where('month', $month)
                    ->where('year', $year)
                    ->exists();
                
                if ($exists) {
                    continue;
                }
                
                // Assume full attendance for sample payslips
                $presentDays = $daysInMonth;
                
                // Calculate payroll breakdown
                $breakdown = $payrollService->generatePayrollBreakdown(
                    $salaryStructure,
                    $daysInMonth,
                    $presentDays
                );
                
                // Create payslip
                Payroll::create([
                    'user_id' => $user->id,
                    'salary_structure_id' => $salaryStructure->id,
                    'month' => $month,
                    'year' => $year,
                    'working_days' => $daysInMonth,
                    'present_days' => $presentDays,
                    'basic_salary' => $breakdown['earnings']['basic_salary'],
                    'hra' => $breakdown['earnings']['hra'],
                    'conveyance' => $breakdown['earnings']['conveyance'],
                    'medical_allowance' => $breakdown['earnings']['medical_allowance'],
                    'lta' => $breakdown['earnings']['lta'],
                    'other_allowances' => $breakdown['earnings']['other_allowances'],
                    'performance_bonus' => $breakdown['earnings']['performance_bonus'],
                    'gross_salary' => $breakdown['gross_salary'],
                    'provident_fund' => $breakdown['deductions']['provident_fund'],
                    'professional_tax' => $breakdown['deductions']['professional_tax'],
                    'tds' => $breakdown['deductions']['tds'],
                    'esi' => $breakdown['deductions']['esi'],
                    'deductions' => $breakdown['total_deductions'],
                    'employer_pf' => $breakdown['employer_contributions']['employer_pf'],
                    'net_salary' => $breakdown['net_salary'],
                    'generated_date' => $date,
                    'status' => 'paid',
                ]);
                
                $this->command->info("Payslip created for {$user->name} - {$date->format('F Y')} - Net: ₹" . number_format($breakdown['net_salary'], 2));
            }
        }
        
        $this->command->info('Sample payslips for last 3 months seeded successfully!');
    }
}
