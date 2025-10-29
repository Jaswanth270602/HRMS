<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = User::with('employee')
            ->where('is_active', true)
            ->orderBy('name', 'asc')
            ->paginate(20);
        
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'mobile' => 'nullable|string|max:20',
            'personal_email' => 'nullable|email',
            'designation' => 'nullable|string|max:255',
            'role' => 'required|in:admin,employee',
            'employee_code' => 'required|unique:employees,employee_code',
            'department' => 'nullable|string|max:255',
            'joining_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('password123'), // Default password
            'mobile' => $request->mobile,
            'personal_email' => $request->personal_email,
            'designation' => $request->designation,
            'role' => $request->role,
            'is_active' => true,
        ]);

        Employee::create([
            'user_id' => $user->id,
            'employee_code' => $request->employee_code,
            'department' => $request->department,
            'joining_date' => $request->joining_date ?? now(),
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee created successfully! Default password: password123');
    }

    public function edit(User $user)
    {
        return view('employees.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'mobile' => 'nullable|string|max:20',
            'personal_email' => 'nullable|email',
            'designation' => 'nullable|string|max:255',
            'role' => 'required|in:admin,employee',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'personal_email' => $request->personal_email,
            'designation' => $request->designation,
            'role' => $request->role,
        ]);

        if ($user->employee) {
            $user->employee->update([
                'department' => $request->department,
            ]);
        }

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully!');
    }

    public function destroy(User $user)
    {
        $user->update(['is_active' => false]);
        
        return back()->with('success', 'Employee deactivated successfully!');
    }
}
