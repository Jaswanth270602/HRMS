<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            // Detailed Earnings
            $table->decimal('basic_salary', 10, 2)->after('present_days')->default(0);
            $table->decimal('hra', 10, 2)->after('basic_salary')->default(0);
            $table->decimal('conveyance', 10, 2)->after('hra')->default(0);
            $table->decimal('medical_allowance', 10, 2)->after('conveyance')->default(0);
            $table->decimal('lta', 10, 2)->after('medical_allowance')->default(0);
            $table->decimal('other_allowances', 10, 2)->after('lta')->default(0);
            $table->decimal('performance_bonus', 10, 2)->after('other_allowances')->default(0);
            
            // Detailed Deductions
            $table->decimal('provident_fund', 10, 2)->after('deductions')->default(0);
            $table->decimal('professional_tax', 10, 2)->after('provident_fund')->default(0);
            $table->decimal('tds', 10, 2)->after('professional_tax')->default(0);
            $table->decimal('esi', 10, 2)->after('tds')->default(0);
            
            // Employer Contributions
            $table->decimal('employer_pf', 10, 2)->after('esi')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropColumn([
                'basic_salary',
                'hra',
                'conveyance',
                'medical_allowance',
                'lta',
                'other_allowances',
                'performance_bonus',
                'provident_fund',
                'professional_tax',
                'tds',
                'esi',
                'employer_pf',
            ]);
        });
    }
};
