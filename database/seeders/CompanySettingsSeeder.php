<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CompanySetting;

class CompanySettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CompanySetting::create([
            'company_name' => 'AGDP Fintech Private Limited',
            'address' => 'Hyderabad, India',
            'contact_email' => 'info@agdpfintech.com',
            'contact_phone' => '9182833262',
            'website' => 'www.agdpfintech.com',
            'payslip_footer_note' => 'This is a system-generated payslip. For any queries, please contact HR department. All information is confidential.',
            'tax_regime' => 'new',
        ]);

        $this->command->info('Company settings seeded successfully!');
    }
}
