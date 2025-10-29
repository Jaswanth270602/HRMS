<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test admin can access employee list
     */
    public function test_admin_can_access_employee_list(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/employees');

        $response->assertStatus(200);
        $response->assertViewIs('employees.index');
    }

    /**
     * Test employee cannot access employee list
     */
    public function test_employee_cannot_access_employee_list(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);

        $response = $this->actingAs($employee)->get('/employees');

        $response->assertStatus(403); // Forbidden
    }

    /**
     * Test admin can view create employee page
     */
    public function test_admin_can_view_create_employee_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/employees/create');

        $response->assertStatus(200);
        $response->assertViewIs('employees.create');
    }

    /**
     * Test admin can create new employee
     */
    public function test_admin_can_create_new_employee(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $employeeData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'mobile' => '1234567890',
            'designation' => 'Software Developer',
            'department' => 'Technology',
            'employee_code' => 'EMP999',
            'joining_date' => '2025-01-01',
            'role' => 'employee',
        ];

        $response = $this->actingAs($admin)->post('/employees', $employeeData);

        $response->assertRedirect('/employees');
        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
            'name' => 'John Doe',
        ]);
        $this->assertDatabaseHas('employees', [
            'employee_code' => 'EMP999',
        ]);
    }

    /**
     * Test admin can edit employee
     */
    public function test_admin_can_edit_employee(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        Employee::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($admin)->get("/employees/{$user->id}/edit");

        $response->assertStatus(200);
        $response->assertViewIs('employees.edit');
    }

    /**
     * Test admin can update employee
     */
    public function test_admin_can_update_employee(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['name' => 'Old Name']);
        Employee::factory()->create(['user_id' => $user->id]);

        $updateData = [
            'name' => 'New Name',
            'email' => $user->email,
            'mobile' => '9876543210',
            'designation' => 'Senior Developer',
            'department' => 'Technology',
        ];

        $response = $this->actingAs($admin)->put("/employees/{$user->id}", $updateData);

        $response->assertRedirect('/employees');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Name',
            'designation' => 'Senior Developer',
        ]);
    }

    /**
     * Test admin can delete employee
     */
    public function test_admin_can_delete_employee(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        Employee::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($admin)->delete("/employees/{$user->id}");

        $response->assertRedirect('/employees');
        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }

    /**
     * Test employee creation requires valid email
     */
    public function test_employee_creation_requires_valid_email(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $employeeData = [
            'name' => 'John Doe',
            'email' => 'invalid-email',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->actingAs($admin)->post('/employees', $employeeData);

        $response->assertSessionHasErrors(['email']);
    }

    /**
     * Test employee creation requires unique email
     */
    public function test_employee_creation_requires_unique_email(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $existing = User::factory()->create(['email' => 'existing@example.com']);

        $employeeData = [
            'name' => 'John Doe',
            'email' => 'existing@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'mobile' => '1234567890',
            'designation' => 'Developer',
            'department' => 'Tech',
            'employee_code' => 'EMP001',
            'joining_date' => '2025-01-01',
        ];

        $response = $this->actingAs($admin)->post('/employees', $employeeData);

        $response->assertSessionHasErrors(['email']);
    }
}
