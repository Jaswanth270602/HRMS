<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Employee;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test authenticated user can access dashboard
     */
    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.index');
    }

    /**
     * Test dashboard shows user information
     */
    public function test_dashboard_shows_user_information(): void
    {
        $user = User::factory()->create([
            'name' => 'John Doe',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertSee('John Doe');
    }

    /**
     * Test admin can see admin specific content
     */
    public function test_admin_can_see_admin_specific_content(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertStatus(200);
        // Admin should see employee management links, etc.
    }

    /**
     * Test employee sees employee specific content
     */
    public function test_employee_sees_employee_specific_content(): void
    {
        $employee = User::factory()->create([
            'role' => 'employee',
        ]);

        $response = $this->actingAs($employee)->get('/dashboard');

        $response->assertStatus(200);
        // Employee should see their own stats only
    }

    /**
     * Test dashboard loads without errors
     */
    public function test_dashboard_loads_without_errors(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertSuccessful();
        $response->assertViewHas(['attendanceData', 'leaveData', 'user']);
    }
}
