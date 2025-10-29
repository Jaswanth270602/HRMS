<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user can access attendance page
     */
    public function test_user_can_access_attendance_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/attendance');

        $response->assertStatus(200);
        $response->assertViewIs('attendance.index');
    }

    /**
     * Test user can clock in
     */
    public function test_user_can_clock_in(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/attendance/clock-in');

        $response->assertRedirect('/attendance');
        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
            'date' => Carbon::today()->toDateString(),
        ]);
    }

    /**
     * Test user cannot clock in twice on same day
     */
    public function test_user_cannot_clock_in_twice_on_same_day(): void
    {
        $user = User::factory()->create();

        Attendance::create([
            'user_id' => $user->id,
            'date' => Carbon::today(),
            'clock_in' => Carbon::now(),
            'status' => 'present',
        ]);

        $response = $this->actingAs($user)->post('/attendance/clock-in');

        $response->assertSessionHas('error');
    }

    /**
     * Test user can clock out
     */
    public function test_user_can_clock_out(): void
    {
        $user = User::factory()->create();

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'date' => Carbon::today(),
            'clock_in' => Carbon::now()->subHours(8),
            'status' => 'present',
        ]);

        $response = $this->actingAs($user)->post('/attendance/clock-out');

        $response->assertRedirect('/attendance');
        $this->assertDatabaseHas('attendances', [
            'id' => $attendance->id,
        ]);
        
        $attendance->refresh();
        $this->assertNotNull($attendance->clock_out);
    }

    /**
     * Test user cannot clock out without clocking in
     */
    public function test_user_cannot_clock_out_without_clocking_in(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/attendance/clock-out');

        $response->assertSessionHas('error');
    }

    /**
     * Test attendance logs are displayed
     */
    public function test_attendance_logs_are_displayed(): void
    {
        $user = User::factory()->create();

        Attendance::factory()->count(5)->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->get('/attendance');

        $response->assertStatus(200);
        $response->assertViewHas('todayAttendance');
    }

    /**
     * Test attendance analytics page works
     */
    public function test_attendance_analytics_page_works(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/attendance/analytics');

        $response->assertStatus(200);
        $response->assertViewIs('attendance.analytics');
    }

    /**
     * Test working hours are calculated correctly
     */
    public function test_working_hours_are_calculated_correctly(): void
    {
        $user = User::factory()->create();

        $clockIn = Carbon::today()->setTime(9, 0, 0);
        $clockOut = Carbon::today()->setTime(17, 0, 0);

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'date' => Carbon::today(),
            'clock_in' => $clockIn,
            'clock_out' => $clockOut,
            'status' => 'present',
        ]);

        $this->assertEquals(8, $attendance->working_hours);
    }
}
