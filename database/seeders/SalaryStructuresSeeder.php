<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\SalaryStructure;

class SalaryStructuresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = [
            // Jaswanth - Senior Software Engineer
            [
                'email' => 'jaswanth@agdpfintech.com',
                'ctc' => 1548000, // 15.48 LPA (1,29,000 per month)
            ],
            // Priya - HR Manager (Admin)
            [
                'email' => 'npriya@agdpfintech.com',
                'ctc' => 1200000, // 12 LPA
            ],
            // Raja - Junior Software Developer
            [
                'email' => 'rajesh.n@agdpfintech.com',
                'ctc' => 480000, // 4.8 LPA (40,000 per month - No TDS)
            ],
            // Usha - Junior Software Developer
            [
                'email' => 'usha.r@agdpfintech.com',
                'ctc' => 480000, // 4.8 LPA (40,000 per month - No TDS)
            ],
        ];

        foreach ($employees as $empData) {
            $user = User::where('email', $empData['email'])->first();
            
            if ($user) {
                $ctc = $empData['ctc'];
                
                // Calculate salary components (standard breakdown)
                $basicSalary = ($ctc * 0.40) / 12; // 40% of CTC
                $hra = ($ctc * 0.20) / 12; // 20% of CTC
                $conveyance = 1600; // Fixed
                $medicalAllowance = 1250; // Fixed
                $lta = ($ctc * 0.033) / 12; // 3.3% of CTC
                $otherAllowances = ($ctc / 12) - ($basicSalary + $hra + $conveyance + $medicalAllowance + $lta);
                
                // PF is 12% of basic (capped at 15000 basic)
                $pfBasic = min($basicSalary, 15000);
                $providentFund = $pfBasic * 0.12;
                
                // Professional Tax
                $monthlySalary = $ctc / 12;
                if ($monthlySalary <= 7500) {
                    $professionalTax = 0;
                } elseif ($monthlySalary <= 10000) {
                    $professionalTax = 175;
                } else {
                    $professionalTax = 200;
                }
                
                $employerPF = $providentFund;

                SalaryStructure::create([
                    'user_id' => $user->id,
                    'basic_salary' => round($basicSalary, 2),
                    'hra' => round($hra, 2),
                    'conveyance' => $conveyance,
                    'medical_allowance' => $medicalAllowance,
                    'lta' => round($lta, 2),
                    'other_allowances' => round($otherAllowances, 2),
                    'provident_fund' => round($providentFund, 2),
                    'professional_tax' => $professionalTax,
                    'employer_pf' => round($employerPF, 2),
                    'performance_bonus' => 0,
                    'ctc' => $ctc,
                    'is_active' => true,
                ]);
                
                $this->command->info("Salary structure created for {$user->name} - CTC: ₹" . number_format($ctc));
            }
        }
        
        $this->command->info('Salary structures seeded successfully!');
    }
}
