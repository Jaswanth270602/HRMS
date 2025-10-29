<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Leave;
use App\Models\LeaveBalance;
use Carbon\Carbon;

class LeaveTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user can access leaves page
     */
    public function test_user_can_access_leaves_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/leaves');

        $response->assertStatus(200);
        $response->assertViewIs('leaves.index');
    }

    /**
     * Test leave balance is created automatically
     */
    public function test_leave_balance_is_created_automatically(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/leaves');

        $this->assertDatabaseHas('leave_balances', [
            'user_id' => $user->id,
            'year' => date('Y'),
        ]);
    }

    /**
     * Test user can apply for casual leave
     */
    public function test_user_can_apply_for_casual_leave(): void
    {
        $user = User::factory()->create();

        LeaveBalance::create([
            'user_id' => $user->id,
            'year' => date('Y'),
            'casual_total' => 12,
        ]);

        $response = $this->actingAs($user)->post('/leaves/apply', [
            'leave_type' => 'casual',
            'day_type' => 'full_day',
            'start_date' => Carbon::tomorrow()->toDateString(),
            'end_date' => Carbon::tomorrow()->addDays(2)->toDateString(),
            'reason' => 'Personal work that needs to be done urgently',
        ]);

        $response->assertRedirect('/leaves');
        $this->assertDatabaseHas('leaves', [
            'user_id' => $user->id,
            'leave_type' => 'casual',
            'status' => 'pending',
        ]);
    }

    /**
     * Test user can apply for half-day leave
     */
    public function test_user_can_apply_for_half_day_leave(): void
    {
        $user = User::factory()->create();

        LeaveBalance::create([
            'user_id' => $user->id,
            'year' => date('Y'),
            'casual_total' => 12,
        ]);

        $date = Carbon::tomorrow()->toDateString();

        $response = $this->actingAs($user)->post('/leaves/apply', [
            'leave_type' => 'casual',
            'day_type' => 'half_day',
            'start_date' => $date,
            'end_date' => $date,
            'reason' => 'Medical appointment in the afternoon',
        ]);

        $response->assertRedirect('/leaves');
        $this->assertDatabaseHas('leaves', [
            'user_id' => $user->id,
            'day_type' => 'half_day',
            'total_days' => 0.5,
        ]);
    }

    /**
     * Test user cannot apply for leave without sufficient balance
     */
    public function test_user_cannot_apply_for_leave_without_sufficient_balance(): void
    {
        $user = User::factory()->create();

        LeaveBalance::create([
            'user_id' => $user->id,
            'year' => date('Y'),
            'casual_total' => 12,
            'casual_used' => 12,
        ]);

        $response = $this->actingAs($user)->post('/leaves/apply', [
            'leave_type' => 'casual',
            'day_type' => 'full_day',
            'start_date' => Carbon::tomorrow()->toDateString(),
            'end_date' => Carbon::tomorrow()->toDateString(),
            'reason' => 'Personal work that needs to be done urgently',
        ]);

        $response->assertSessionHas('error');
    }

    /**
     * Test user cannot apply for multiple half-day leaves in same month
     */
    public function test_user_cannot_apply_for_multiple_half_day_leaves_in_same_month(): void
    {
        $user = User::factory()->create();

        $leaveBalance = LeaveBalance::create([
            'user_id' => $user->id,
            'year' => date('Y'),
            'casual_total' => 12,
            'half_day_months_used' => [Carbon::tomorrow()->month],
        ]);

        $date = Carbon::tomorrow()->toDateString();

        $response = $this->actingAs($user)->post('/leaves/apply', [
            'leave_type' => 'casual',
            'day_type' => 'half_day',
            'start_date' => $date,
            'end_date' => $date,
            'reason' => 'Medical appointment in the afternoon',
        ]);

        $response->assertSessionHas('error');
    }

    /**
     * Test admin can approve leave
     */
    public function test_admin_can_approve_leave(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create(['role' => 'employee']);

        LeaveBalance::create([
            'user_id' => $employee->id,
            'year' => date('Y'),
            'casual_total' => 12,
        ]);

        $leave = Leave::create([
            'user_id' => $employee->id,
            'leave_type' => 'casual',
            'day_type' => 'full_day',
            'start_date' => Carbon::tomorrow(),
            'end_date' => Carbon::tomorrow(),
            'total_days' => 1,
            'reason' => 'Personal work',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->post("/leaves/{$leave->id}/approve");

        $response->assertRedirect();
        $this->assertDatabaseHas('leaves', [
            'id' => $leave->id,
            'status' => 'approved',
            'approved_by' => $admin->id,
        ]);
    }

    /**
     * Test admin can reject leave
     */
    public function test_admin_can_reject_leave(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create(['role' => 'employee']);

        $leave = Leave::create([
            'user_id' => $employee->id,
            'leave_type' => 'casual',
            'day_type' => 'full_day',
            'start_date' => Carbon::tomorrow(),
            'end_date' => Carbon::tomorrow(),
            'total_days' => 1,
            'reason' => 'Personal work',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->post("/leaves/{$leave->id}/reject", [
            'comments' => 'Not enough staff available',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('leaves', [
            'id' => $leave->id,
            'status' => 'rejected',
            'approved_by' => $admin->id,
        ]);
    }

    /**
     * Test leave balance is updated after approval
     */
    public function test_leave_balance_is_updated_after_approval(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create(['role' => 'employee']);

        $leaveBalance = LeaveBalance::create([
            'user_id' => $employee->id,
            'year' => date('Y'),
            'casual_total' => 12,
            'casual_used' => 0,
        ]);

        $leave = Leave::create([
            'user_id' => $employee->id,
            'leave_type' => 'casual',
            'day_type' => 'full_day',
            'start_date' => Carbon::tomorrow(),
            'end_date' => Carbon::tomorrow()->addDay(),
            'total_days' => 2,
            'reason' => 'Personal work',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->post("/leaves/{$leave->id}/approve");

        $leaveBalance->refresh();
        $this->assertEquals(2, $leaveBalance->casual_used);
    }

    /**
     * Test leave analytics page works
     */
    public function test_leave_analytics_page_works(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/leaves/analytics');

        $response->assertStatus(200);
        $response->assertViewIs('leaves.analytics');
        $response->assertViewHas('leaveData');
    }

    /**
     * Test employee cannot approve their own leave
     */
    public function test_employee_cannot_approve_their_own_leave(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);

        $leave = Leave::create([
            'user_id' => $employee->id,
            'leave_type' => 'casual',
            'day_type' => 'full_day',
            'start_date' => Carbon::tomorrow(),
            'end_date' => Carbon::tomorrow(),
            'total_days' => 1,
            'reason' => 'Personal work',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($employee)->post("/leaves/{$leave->id}/approve");

        $response->assertStatus(403); // Forbidden
    }
}
