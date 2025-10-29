<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\SalaryStructure;
use App\Models\Payroll;
use Carbon\Carbon;

class PayrollTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user can access their payslips
     */
    public function test_user_can_access_their_payslips(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/payroll/my-payslips');

        $response->assertStatus(200);
        $response->assertViewIs('payroll.my-payslips');
    }

    /**
     * Test admin can access payroll index
     */
    public function test_admin_can_access_payroll_index(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/payroll');

        $response->assertStatus(200);
        $response->assertViewIs('payroll.index');
    }

    /**
     * Test admin can access salary structures page
     */
    public function test_admin_can_access_salary_structures_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/payroll/salary-structures');

        $response->assertStatus(200);
        $response->assertViewIs('payroll.salary-structures');
    }

    /**
     * Test admin can create salary structure
     */
    public function test_admin_can_create_salary_structure(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create();

        $salaryData = [
            'user_id' => $employee->id,
            'basic_salary' => 50000,
            'hra' => 10000,
            'conveyance' => 2000,
            'medical_allowance' => 1500,
            'lta' => 2000,
            'other_allowances' => 1000,
            'provident_fund' => 6000,
            'professional_tax' => 200,
            'employer_pf' => 6000,
            'performance_bonus' => 5000,
        ];

        $response = $this->actingAs($admin)->post('/payroll/salary-structures', $salaryData);

        $response->assertRedirect();
        $this->assertDatabaseHas('salary_structures', [
            'user_id' => $employee->id,
            'basic_salary' => 50000,
        ]);
    }

    /**
     * Test admin can access payroll generation page
     */
    public function test_admin_can_access_payroll_generation_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/payroll/generate');

        $response->assertStatus(200);
        $response->assertViewIs('payroll.generate');
    }

    /**
     * Test admin can generate payroll
     */
    public function test_admin_can_generate_payroll(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create();
        
        $salaryStructure = SalaryStructure::create([
            'user_id' => $employee->id,
            'basic_salary' => 50000,
            'hra' => 10000,
            'conveyance' => 2000,
            'medical_allowance' => 1500,
            'lta' => 2000,
            'other_allowances' => 1000,
            'provident_fund' => 6000,
            'professional_tax' => 200,
            'employer_pf' => 6000,
            'performance_bonus' => 0,
            'ctc' => 800000,
            'is_active' => true,
        ]);

        $payrollData = [
            'user_id' => $employee->id,
            'month' => Carbon::now()->month,
            'year' => Carbon::now()->year,
        ];

        $response = $this->actingAs($admin)->post('/payroll/generate', $payrollData);

        $response->assertRedirect();
        $this->assertDatabaseHas('payrolls', [
            'user_id' => $employee->id,
            'month' => Carbon::now()->month,
            'year' => Carbon::now()->year,
        ]);
    }

    /**
     * Test user can view their payslip
     */
    public function test_user_can_view_their_payslip(): void
    {
        $user = User::factory()->create();
        
        $salaryStructure = SalaryStructure::create([
            'user_id' => $user->id,
            'basic_salary' => 50000,
            'hra' => 10000,
            'conveyance' => 2000,
            'medical_allowance' => 1500,
            'lta' => 2000,
            'other_allowances' => 1000,
            'provident_fund' => 6000,
            'professional_tax' => 200,
            'employer_pf' => 6000,
            'performance_bonus' => 0,
            'ctc' => 800000,
            'is_active' => true,
        ]);

        $payroll = Payroll::create([
            'user_id' => $user->id,
            'salary_structure_id' => $salaryStructure->id,
            'month' => Carbon::now()->month,
            'year' => Carbon::now()->year,
            'working_days' => 22,
            'present_days' => 22,
            'gross_salary' => 66500,
            'deductions' => 6200,
            'net_salary' => 60300,
            'generated_date' => Carbon::now(),
            'status' => 'generated',
        ]);

        $response = $this->actingAs($user)->get("/payroll/{$payroll->id}/view");

        $response->assertStatus(200);
        $response->assertViewIs('payroll.view');
    }

    /**
     * Test user cannot view another user's payslip
     */
    public function test_user_cannot_view_another_users_payslip(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        $salaryStructure = SalaryStructure::create([
            'user_id' => $user2->id,
            'basic_salary' => 50000,
            'hra' => 10000,
            'conveyance' => 2000,
            'medical_allowance' => 1500,
            'lta' => 2000,
            'other_allowances' => 1000,
            'provident_fund' => 6000,
            'professional_tax' => 200,
            'employer_pf' => 6000,
            'performance_bonus' => 0,
            'ctc' => 800000,
            'is_active' => true,
        ]);

        $payroll = Payroll::create([
            'user_id' => $user2->id,
            'salary_structure_id' => $salaryStructure->id,
            'month' => Carbon::now()->month,
            'year' => Carbon::now()->year,
            'working_days' => 22,
            'present_days' => 22,
            'gross_salary' => 66500,
            'deductions' => 6200,
            'net_salary' => 60300,
            'generated_date' => Carbon::now(),
            'status' => 'generated',
        ]);

        $response = $this->actingAs($user1)->get("/payroll/{$payroll->id}/view");

        $response->assertStatus(403); // Forbidden
    }

    /**
     * Test employee cannot access admin payroll pages
     */
    public function test_employee_cannot_access_admin_payroll_pages(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);

        $response = $this->actingAs($employee)->get('/payroll/generate');

        $response->assertStatus(403);
    }

    /**
     * Test payroll cannot be generated twice for same month
     */
    public function test_payroll_cannot_be_generated_twice_for_same_month(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create();
        
        $salaryStructure = SalaryStructure::create([
            'user_id' => $employee->id,
            'basic_salary' => 50000,
            'hra' => 10000,
            'conveyance' => 2000,
            'medical_allowance' => 1500,
            'lta' => 2000,
            'other_allowances' => 1000,
            'provident_fund' => 6000,
            'professional_tax' => 200,
            'employer_pf' => 6000,
            'performance_bonus' => 0,
            'ctc' => 800000,
            'is_active' => true,
        ]);

        // Create existing payroll
        Payroll::create([
            'user_id' => $employee->id,
            'salary_structure_id' => $salaryStructure->id,
            'month' => Carbon::now()->month,
            'year' => Carbon::now()->year,
            'working_days' => 22,
            'present_days' => 22,
            'gross_salary' => 66500,
            'deductions' => 6200,
            'net_salary' => 60300,
            'generated_date' => Carbon::now(),
            'status' => 'generated',
        ]);

        $payrollData = [
            'user_id' => $employee->id,
            'month' => Carbon::now()->month,
            'year' => Carbon::now()->year,
        ];

        $response = $this->actingAs($admin)->post('/payroll/generate', $payrollData);

        $response->assertSessionHas('error');
    }
}
